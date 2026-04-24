<?php

function connectDB()
{
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "complaintmanagement";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}

function userSignup($username, $email, $hashed_password)
{
    $conn = connectDB();

    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        error_log("Prepare failed: " . $conn->error);
        return false;
    }

    $role = 'user';
    $stmt->bind_param("ssss", $username, $email, $hashed_password, $role);

    if ($stmt->execute()) {
        error_log("User signup successful for email: " . $email);
        return true;
    } else {
        error_log("Error during user signup: " . $stmt->error);
        return false;
    }
}

function departmentSignup($username, $email, $hashed_password, $department_id) {
    $conn = connectDB();

    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role, department_id) VALUES (?, ?, ?, ?, ?)");
    if (!$stmt) {
        error_log("Prepare failed: " . $conn->error);
        return false;
    }

    $role = 'department'; // Explicitly set role to 'department'
    $stmt->bind_param("ssssi", $username, $email, $hashed_password, $role, $department_id);

    if ($stmt->execute()) {
        error_log("Department signup successful for email: " . $email);
        $stmt->close();
        $conn->close();
        return true;
    } else {
        error_log("Error during department signup: " . $stmt->error);
        $stmt->close();
        $conn->close();
        return false;
    }
}


function userLogin($email, $password)
{
    $conn = connectDB();
    $stmt = $conn->prepare("SELECT id, username, password, role, department_id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            return $user;
        } else {
            error_log("Password verification failed for user: " . $email);
        }
    } else {
        error_log("No user found with email: " . $email);
    }

    return null;
}

function uploadPhoto($file) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $targetFile = $targetDir . basename($file["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    $check = getimagesize($file["tmp_name"]);
    if ($check !== false) {
        $uploadOk = 1;
    } else {
        return "File is not an image.";
        $uploadOk = 0;
    }

    if ($file["size"] > 500000) {
        return "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        return "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    if ($uploadOk == 0) {
        return "Sorry, your file was not uploaded.";
    } else {
        if (move_uploaded_file($file["tmp_name"], $targetFile)) {
            return basename($file["name"]);
        } else {
            return "Sorry, there was an error uploading your file.";
        }
    }
}

function createComplaint($user_id, $title, $description, $category_id, $subcategory_id = null, $photo = null)
{
    try {
        $conn = connectDB();
        $stmt = $conn->prepare("INSERT INTO complaints (user_id, title, description, status, img) VALUES (?, ?, ?, ?, ?)");
        $status = 'Pending';
        $stmt->bind_param("issss", $user_id, $title, $description, $status, $photo);
        $stmt->execute();

        $complaint_id = $stmt->insert_id;

        $categoryStmt = $conn->prepare("INSERT INTO complaintcategories (complaint_id, category_id, subcategory_id) VALUES (?, ?, ?)");
        $categoryStmt->bind_param("iii", $complaint_id, $category_id, $subcategory_id);
        $categoryStmt->execute();
        $stmt->close();
        $categoryStmt->close();
        $conn->close();

        return true;
    } catch (Exception $e) {
        error_log("Error creating complaint: " . $e->getMessage());
        return false;
    }
}

function fetchComplaints($user_id = null)
{
    $conn = connectDB();
    $query = "
        SELECT c.complaint_id, c.title, c.description, c.status, c.created_at, c.img, c.department_id,
               COALESCE(cat.category_name, 'Uncategorized') AS category_name, 
               COALESCE(subcat.subcategory_name, 'N/A') AS subcategory_name, 
               u.username
        FROM Complaints c
        LEFT JOIN ComplaintCategories cc ON c.complaint_id = cc.complaint_id
        LEFT JOIN Categories cat ON cc.category_id = cat.category_id
        LEFT JOIN Subcategories subcat ON cc.subcategory_id = subcat.subcategory_id
        JOIN Users u ON c.user_id = u.id
    ";

    if ($user_id) {
        $query .= " WHERE c.user_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $result = $conn->query($query);
    }

    $complaints = [];
    while ($row = $result->fetch_assoc()) {
        $complaints[] = $row;
    }

    return $complaints;
}

function updateComplaint($complaint_id, $user_id, $title, $description, $category_id, $subcategory_id, $photo = null)
{
    $conn = connectDB();

    $query = "UPDATE Complaints SET ";
    $params = [];
    $types = "";

    if (!empty($title)) {
        $query .= "title = ?, ";
        $params[] = $title;
        $types .= "s";
    }

    if (!empty($description)) {
        $query .= "description = ?, ";
        $params[] = $description;
        $types .= "s";
    }

    if (!empty($photo)) {
        $query .= "img = ?, ";
        $params[] = $photo;
        $types .= "s";
    }

    $query = rtrim($query, ', ') . " WHERE complaint_id = ? AND user_id = ?";
    $params[] = $complaint_id;
    $params[] = $user_id;
    $types .= "ii";

    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();

    $query2 = "UPDATE ComplaintCategories SET category_id = ?, subcategory_id = ? WHERE complaint_id = ?";
    $stmt2 = $conn->prepare($query2);
    $stmt2->bind_param("iii", $category_id, $subcategory_id, $complaint_id);
    $stmt2->execute();

    $stmt2->close();
    $stmt->close();
    $conn->close();

    return true;
}

function fetchComplaintById($complaint_id)
{
    $conn = connectDB();
    $stmt = $conn->prepare("SELECT * FROM complaints WHERE complaint_id = ?");
    $stmt->bind_param("i", $complaint_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function deleteComplaint($complaint_id, $user_id)
{
    try {
        $conn = connectDB();
        $categoryStmt = $conn->prepare("DELETE FROM complaintcategories WHERE complaint_id = ?");
        $categoryStmt->bind_param("i", $complaint_id);
        $categoryStmt->execute();
        $stmt = $conn->prepare("DELETE FROM complaints WHERE complaint_id = ? AND user_id = ?");
        $stmt->bind_param("ii", $complaint_id, $user_id);
        $stmt->execute();

        return $stmt->affected_rows > 0;
    } catch (Exception $e) {
        die('Error: ' . $e->getMessage());
    }
}

function validateUsername($username)
{
    $alphaRegex = '/^[A-Za-z]+$/';

    if (empty($username)) {
        return "Username is required.";
    } elseif (!preg_match($alphaRegex, $username)) {
        return "Username must contain only alphabets.";
    }

    return "";
}

function validateEmail($email)
{
    if (empty($email)) {
        return "Email is required.";
    }

    if (strpos($email, "@") === false || substr($email, -4) !== ".com") {
        return "Invalid email format.";
    }
    $parts = explode("@", $email);
    if (count($parts) !== 2) {
        return "Invalid email format.";
    }

    $username = $parts[0];
    $domain = $parts[1];

    if (!ctype_alpha($username[0])) {
        return "Email must start with a letter.";
    }

    return "";
}

function validateSignupInputs($username, $email, $password, $confirmPassword)
{
    $errors = [];

    if (empty($username)) {
        $errors[] = "Username is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    }

    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }

    return $errors;
}

function fetchUserById($user_id) {
    $conn = connectDB();
    $stmt = $conn->prepare("SELECT * FROM Users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $user;
}

function updateUser($user_id, $username, $password = null) {
    $conn = connectDB();
    if ($password) {
        $stmt = $conn->prepare("UPDATE Users SET username = ?, password = ? WHERE id = ?");
        $stmt->bind_param("ssi", $username, $password, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE Users SET username = ? WHERE id = ?");
        $stmt->bind_param("si", $username, $user_id);
    }
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

function updateComplaintStatus($complaint_id, $status)
{
    $conn = connectDB();
    $stmt = $conn->prepare("UPDATE complaints SET status = ? WHERE complaint_id = ?");
    $stmt->bind_param("si", $status, $complaint_id);

    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

function fetchCategories()
{
    $conn = connectDB();
    $result = $conn->query("SELECT * FROM categories");

    $categories = [];
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }

    return $categories;
}

function fetchSubcategories($category_id)
{
    $conn = connectDB();
    $stmt = $conn->prepare("SELECT * FROM Subcategories WHERE category_id = ?");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $subcategories = [];
    while ($row = $result->fetch_assoc()) {
        $subcategories[] = $row;
    }
    return $subcategories;
}

function addCategory($category_name)
{
    $conn = connectDB();
    $stmt = $conn->prepare("INSERT INTO categories (category_name) VALUES (?)");
    $stmt->bind_param("s", $category_name);

    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

function addSubCategory($subcategory_name, $category_id) {
    $conn = connectDB();


    $stmt = $conn->prepare("SELECT COUNT(*) FROM Subcategories WHERE subcategory_name = ? AND category_id = ?");
    $stmt->bind_param("si", $subcategory_name, $category_id);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if ($count > 0) {
        return false;
    }

    $stmt = $conn->prepare("INSERT INTO Subcategories (subcategory_name, category_id) VALUES (?, ?)");
    $stmt->bind_param("si", $subcategory_name, $category_id);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}

function updateCategory($category_id, $category_name) {
    $conn = connectDB();
    $stmt = $conn->prepare("UPDATE Categories SET category_name = ? WHERE category_id = ?");
    $stmt->bind_param("si", $category_name, $category_id);
    
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

function deleteCategory($category_id) {
    $conn = connectDB();
    
    $stmt = $conn->prepare("SELECT COUNT(*) as complaint_count FROM complaintcategories WHERE category_id = ?");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    if ($data['complaint_count'] > 0) {
       
        $defaultCategoryQuery = "SELECT category_id FROM Categories WHERE category_name = 'Uncategorized' LIMIT 1";
        $defaultCategoryResult = $conn->query($defaultCategoryQuery);
        $defaultCategory = $defaultCategoryResult->fetch_assoc();

        if ($defaultCategory) {
         
            $updateComplaintsStmt = $conn->prepare("UPDATE complaintcategories SET category_id = ? WHERE category_id = ?");
            $updateComplaintsStmt->bind_param("ii", $defaultCategory['category_id'], $category_id);
            $updateComplaintsStmt->execute();
        }
    }

 
    $stmt = $conn->prepare("DELETE FROM Categories WHERE category_id = ?");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();

    return $stmt->affected_rows > 0;
}

function updateSubcategory($subcategory_id, $subcategory_name, $category_id) {
    $conn = connectDB();
    $stmt = $conn->prepare("UPDATE Subcategories SET subcategory_name = ?, category_id = ? WHERE subcategory_id = ?");
    $stmt->bind_param("sii", $subcategory_name, $category_id, $subcategory_id);
    
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

function deleteSubcategory($subcategory_id) {
    $conn = connectDB();
    $stmt = $conn->prepare("DELETE FROM Subcategories WHERE subcategory_id = ?");
    $stmt->bind_param("i", $subcategory_id);
    
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

function getAllCategories() {
    try {
        $conn = connectDB();
        $query = "SELECT category_id, category_name FROM Categories";
        $result = $conn->query($query);
        $categories = [];
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
        $conn->close();
        return $categories;
    } catch (Exception $e) {
        error_log("Error fetching categories: " . $e->getMessage());
        return [];
    }
}

function fetchSubcategoriesByCategory($category_id) {
    try {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT subcategory_id, subcategory_name FROM Subcategories WHERE category_id = ?");
        $stmt->bind_param("i", $category_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $subcategories = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        $conn->close();
        return $subcategories;
    } catch (Exception $e) {
        error_log("Error fetching subcategories: " . $e->getMessage());
        return [];
    }
}

function fetchCategoriesWithSubcategories()
{
    $conn = connectDB();

    $categoryQuery = "SELECT * FROM Categories";
    $categoryResult = $conn->query($categoryQuery);

    $categories = [];
    $serial_number = 1;
    while ($category = $categoryResult->fetch_assoc()) {
        $category_id = $category['category_id'];
        $categories[$category_id] = [
            'serial_number' => $serial_number,
            'category_id' => $category['category_id'],
            'category_name' => $category['category_name'],
            'subcategories' => []
        ];
        $serial_number++;
    }

    $subcategoryQuery = "SELECT * FROM Subcategories";
    $subcategoryResult = $conn->query($subcategoryQuery);

    while ($subcategory = $subcategoryResult->fetch_assoc()) {
        $category_id = $subcategory['category_id'];
        if (isset($categories[$category_id])) {
            $categories[$category_id]['subcategories'][] = [
                'subcategory_id' => $subcategory['subcategory_id'],
                'subcategory_name' => $subcategory['subcategory_name']
            ];
        }
    }

    $conn->close();

    return array_values($categories);
}

function isUsernameTaken($username) {
    $conn = connectDB();
    $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();
    $conn->close();
    return $count > 0;
}

function fetchDepartments() {
    $conn = connectDB();
    $result = $conn->query("SELECT * FROM departments");

    $departments = [];
    while ($row = $result->fetch_assoc()) {
        $departments[] = $row;
    }

    return $departments;
}

function assignComplaintToDepartment($complaint_id, $department_id) {
    $conn = connectDB();
    $stmt = $conn->prepare("UPDATE complaints SET department_id = ? WHERE complaint_id = ?");
    $stmt->bind_param("ii", $department_id, $complaint_id);

    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

function fetchComplaintsByDepartment($department_id) {
    $conn = connectDB();
    $stmt = $conn->prepare("
        SELECT c.complaint_id, c.title, c.description, c.status, c.created_at, c.img,
               COALESCE(cat.category_name, 'Uncategorized') AS category_name, 
               COALESCE(subcat.subcategory_name, 'N/A') AS subcategory_name, 
               u.username
        FROM Complaints c
        LEFT JOIN ComplaintCategories cc ON c.complaint_id = cc.complaint_id
        LEFT JOIN Categories cat ON cc.category_id = cat.category_id
        LEFT JOIN Subcategories subcat ON cc.subcategory_id = subcat.subcategory_id
        JOIN Users u ON c.user_id = u.id
        WHERE c.department_id = ?
    ");
    $stmt->bind_param("i", $department_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $complaints = [];
    while ($row = $result->fetch_assoc()) {
        $complaints[] = $row;
    }

    return $complaints;
}