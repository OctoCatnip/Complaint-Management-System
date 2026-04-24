<?php
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirmPassword']);
    $accountType = trim($_POST['accountType']);
    $departmentId = $accountType === 'department' ? trim($_POST['departmentId']) : null;

    $errors = validateSignupInputs($username, $email, $password, $confirmPassword);

    if (isUsernameTaken($username)) {
        $errors[] = 'Username is already taken.';
    }

    if (count($errors) > 0) {
        $error = implode(" ", $errors);
    } else {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        if ($accountType === 'department') {
            if (departmentSignup($username, $email, $hashed_password, $departmentId)) {
                header('Location: login.php');
                exit;
            } else {
                $error = "Error signing up. Please try again.";
            }
        } else {
            if (userSignup($username, $email, $hashed_password)) {
                header('Location: login.php');
                exit;
            } else {
                $error = "Error signing up. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>

<body>
    <div class="container">
        <h1>Signup</h1>
        <p id="error-message" style="color: red;"></p>
        <?php if (isset($error)): ?>
            <p style="color: red;"><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="POST" id="form">
            <div>
                <label for="username"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                        <path d="M480-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM160-160v-112q0-34 17.5-62.5T224-378q62-31 126-46.5T480-440q66 0 130 15.5T736-378q29 15 46.5 43.5T800-272v112H160Z" />
                    </svg></label>
                <input type="text" name="username" id="username" placeholder="username" required>
            </div>

            <div>
                <label for="email">
                    <span>@</span>
                </label>
                <input type="email" name="email" id="email" placeholder="email" required>
            </div>

            <div>
                <label for="password">
                    <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                        <path d="M240-80q-33 0-56.5-23.5T160-160v-400q0-33 23.5-56.5T240-640h40v-80q0-83 58.5-141.5T480-920q83 0 141.5 58.5T680-720v80h40q33 0 56.5 23.5T800-560v400q0 33-23.5 56.5T720-80H240Zm240-200q33 0 56.5-23.5T560-360q0-33-23.5-56.5T480-440q-33 0-56.5 23.5T400-360q0 33 23.5 56.5T480-280ZM360-640h240v-80q0-50-35-85t-85-35q-50 0-85 35t-35 85v80Z" />
                    </svg>
                </label>
                <input type="password" name="password" id="password" placeholder="password" required>
            </div>

            <div>
                <label for="confirmPassword"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                        <path d="M240-80q-33 0-56.5-23.5T160-160v-400q0-33 23.5-56.5T240-640h40v-80q0-83 58.5-141.5T480-920q83 0 141.5 58.5T680-720v80h40q33 0 56.5 23.5T800-560v400q0 33-23.5 56.5T720-80H240Zm240-200q33 0 56.5-23.5T560-360q0-33-23.5-56.5T480-440q-33 0-56.5 23.5T400-360q0 33 23.5 56.5T480-280ZM360-640h240v-80q0-50-35-85t-85-35q-50 0-85 35t-35 85v80Z" />
                    </svg></label>
                <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Repeat password" required>
            </div>

            <div>
                <select name="accountType" id="accountType" required>
                    <option value="user">User</option>
                    <option value="department">Department</option>
                </select>
            </div>

            <div id="departmentSelect" style="display: none;">
                <select name="departmentId" id="departmentId">
                    <?php
                    $departments = fetchDepartments();
                    foreach ($departments as $department) {
                        echo "<option value=\"{$department['department_id']}\">{$department['department_name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <button type="submit">Signup</button>
        </form>
        <p>Have an account? Click here to <a href="login.php">login</a></p>
        <p>Go to home page.<a href="landing.php"> Home</a></p>
    </div>
    <script type="text/javascript" src="JS/validation.js" defer></script>
    <script type="text/javascript" src="JS/signup.js" defer></script>
</body>

</html>