<?php
session_start();
require_once 'functions.php';

$error_message = '';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category_id = $_POST['category_id'];
    $subcategory_id = !empty($_POST['subcategory_id']) ? $_POST['subcategory_id'] : null;
    $photo = null;

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
        if ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
            $error_message = "<p style='color: red;'>Sorry, your file is too large.</p>";
        } else {
            $photo = uploadPhoto($_FILES['photo']);
            if (is_string($photo) && strpos($photo, "Sorry") === 0) {
                $error_message = $photo;
            }
        }
    }

    if (empty($title) || empty($description) || empty($category_id)) {
        $error_message = "All fields are required!";
    } elseif (empty($error_message)) {
        if (createComplaint($user_id, $title, $description, $category_id, $subcategory_id, $photo)) {
            $_SESSION['success_message'] = "<p style='color: green;'>Complaint submitted successfully!</p>";
            header("Location: u_dashboard.php");
            exit;
        } else {
            $error_message = "<p style='color: red;'>Failed to submit the complaint. Please try again.</p>";
        }
    }
}

$categories = fetchCategories();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Complaint</title>
    <link rel="stylesheet" href="CSS/dashboard.css">
    <link rel="stylesheet" href="CSS/form.css">
</head>

<body>
    <div class="container">
        <aside id="side_bar">
            <input type="checkbox" name="" id="toggler">
            <label for="toggler" class="toggler_btn"><svg xmlns="http://www.w3.org/2000/svg" height="35px" viewBox="0 -960 960 960" width="35px" fill="#e8eaed">
                    <path d="M120-240v-80h720v80H120Zm0-200v-80h720v80H120Zm0-200v-80h720v80H120Z" />
                </svg></label>
            <ul class="sidebar_nav">
                <li class="sidebar_item">
                    <a href="u_dashboard.php" class="sidebar_link"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M520-600v-240h320v240H520ZM120-440v-400h320v400H120Zm400 320v-400h320v400H520Zm-400 0v-240h320v240H120Zm80-400h160v-240H200v240Zm400 320h160v-240H600v240Zm0-480h160v-80H600v80ZM200-200h160v-80H200v80Zm160-320Zm240-160Zm0 240ZM360-280Z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar_item">
                    <a href="submit_complaint.php" class="sidebar_link"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M200-120q-33 0-56.5-23.5T120-200v-400q0-33 23.5-56.5T200-680h160v80H200v400h560v-400H600v-80h160q33 0 56.5 23.5T840-600v400q0 33-23.5 56.5T760-120H200Zm280-200L320-480l56-56 64 63v-487h80v487l64-63 56 56-160 160Z" />
                        </svg>
                        <span>Submit Complaint</span>
                    </a>
                </li>

                <li class="sidebar_item">
                    <a href="user_dashboard.php" class="sidebar_link"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="m200-120-80-480h720l-80 480H200Zm67-80h426l51-320H216l51 320Zm133-160h160q17 0 28.5-11.5T600-400q0-17-11.5-28.5T560-440H400q-17 0-28.5 11.5T360-400q0 17 11.5 28.5T400-360ZM240-640q-17 0-28.5-11.5T200-680q0-17 11.5-28.5T240-720h480q17 0 28.5 11.5T760-680q0 17-11.5 28.5T720-640H240Zm80-120q-17 0-28.5-11.5T280-800q0-17 11.5-28.5T320-840h320q17 0 28.5 11.5T680-800q0 17-11.5 28.5T640-760H320Zm-53 560h426-426Z" />
                        </svg>
                        <span>Manage Complain</span>
                    </a>
                </li>

                <li class="sidebar_item">
                    <a href="uprofile_settings.php" class="sidebar_link"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M400-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM80-160v-112q0-33 17-62t47-44q51-26 115-44t141-18h14q6 0 12 2-8 18-13.5 37.5T404-360h-4q-71 0-127.5 18T180-306q-9 5-14.5 14t-5.5 20v32h252q6 21 16 41.5t22 38.5H80Zm560 40-12-60q-12-5-22.5-10.5T584-204l-58 18-40-68 46-40q-2-14-2-26t2-26l-46-40 40-68 58 18q11-8 21.5-13.5T628-460l12-60h80l12 60q12 5 22.5 11t21.5 15l58-20 40 70-46 40q2 12 2 25t-2 25l46 40-40 68-58-18q-11 8-21.5 13.5T732-180l-12 60h-80Zm40-120q33 0 56.5-23.5T760-320q0-33-23.5-56.5T680-400q-33 0-56.5 23.5T600-320q0 33 23.5 56.5T680-240ZM400-560q33 0 56.5-23.5T480-640q0-33-23.5-56.5T400-720q-33 0-56.5 23.5T320-640q0 33 23.5 56.5T400-560Zm0-80Zm12 400Z" />
                        </svg>
                        <span>Profile Settings</span>
                    </a>
                </li>
            </ul>
            <div class="sidebar_footer">
                <a href="logout.php" class="sidebar_link"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                        <path d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h280v80H200v560h280v80H200Zm440-160-55-58 102-102H360v-80h327L585-622l55-58 200 200-200 200Z" />
                    </svg>
                    <span>LogOut</span>
                </a>
            </div>
        </aside>

        <div class="main">
            <div class="content">
                <h2>Submit a Complaint</h2>
                <?php if (!empty($error_message)): ?>
                    <div class="error_message"><?php echo $error_message; ?></div>
                <?php endif; ?>
                <?php if (isset($_SESSION['success_message'])): ?>
                    <div class="success_message"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
                <?php endif; ?>
                <form method="POST" action="submit_complaint.php" enctype="multipart/form-data">
                    <label for="title">Title:</label>
                    <input type="text" name="title" id="title" required><br>

                    <label for="description">Description:</label>
                    <textarea name="description" id="description" required></textarea><br>

                    <label for="category_id">Category:</label>
                    <select name="category_id" id="category_id" onchange="fetchSubcategories(this.value)" required>
                        <option value="">Select a category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['category_id']; ?>"><?= htmlspecialchars($category['category_name']); ?></option>
                        <?php endforeach; ?>
                    </select><br>

                    <label>Subcategory:</label>
                    <select name="subcategory_id" id="subcategory_id">
                        <option value="">Select Subcategory (Optional)</option>
                    </select><br>

                    <div class="img-upload">
                        <label for="photo">Upload Photo:</label>
                        <input type="file" name="photo" id="photo"><br>
                    </div>

                    <button type="submit">Submit</button>
                </form>
            </div>
            <footer>
                <div class="footer_wrap">
                    <div class="copyright_text">
                        <p>© Copyright 2024</p>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="JS/fetchsubcat.js" defer></script>
</body>

</html>