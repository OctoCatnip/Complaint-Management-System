<?php
session_start();
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $user = userLogin($email, $password);

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['department_id'] = $user['department_id'] ?? null;

        if ($user['role'] === 'admin') {
            header('Location: a_dashboard.php');
        } elseif ($user['role'] === 'department') {
            header('Location: d_dashboard.php');
        } else {
            header('Location: u_dashboard.php');
        }
        exit;
    } else {
        $_SESSION['error'] = "Invalid email or password.";
        header('Location: login.php');
        exit;
    }
}

$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>

<body>
    <div class="container">
        <h1>Login</h1>
        <p id="error-message"></p>
        <?php if (!empty($error)): ?>
            <p style="color: red;"><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="POST" id="form">
            <div>
                <label for="email"><span>@</span></label>
                <input type="email" name="email" id="email" placeholder="email" required>
            </div>

            <div>
                <label for="password"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                        <path d="M240-80q-33 0-56.5-23.5T160-160v-400q0-33 23.5-56.5T240-640h40v-80q0-83 58.5-141.5T480-920q83 0 141.5 58.5T680-720v80h40q33 0 56.5 23.5T800-560v400q0 33-23.5 56.5T720-80H240Zm240-200q33 0 56.5-23.5T560-360q0-33-23.5-56.5T480-440q-33 0-56.5 23.5T400-360q0 33 23.5 56.5T480-280ZM360-640h240v-80q0-50-35-85t-85-35q-50 0-85 35t-35 85v80Z" />
                    </svg></label>
                <input type="password" name="password" id="password" placeholder="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
        <p>New here? Click to create an account.<a href="signup.php"> Sign up</a></p>
        <p>Go to home page.<a href="landing.php"> Home</a></p>
    </div>
</body>
</html>