<?php
session_start();
require_once 'functions.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['delete_id'])) {
    $complaint_id = $_GET['delete_id'];
    $user_id = $_SESSION['user_id'];

    if (deleteComplaint($complaint_id, $user_id)) {
        echo "Complaint deleted successfully!";
        header("Location: user_dashboard.php");
        exit;
    } else {
        echo "Failed to delete the complaint. Try again.";
    }
}
?>
