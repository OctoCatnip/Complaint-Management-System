<?php
include 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['category_id'])) {
    $category_id = $_POST['category_id'];

    $result = deleteCategory($category_id);

    if ($result === true) {
        echo "Category deleted successfully.";
    } elseif ($result === false) {
        echo "Failed to delete category.";
    } else {
        echo $result;
    }
} else {
    echo "Invalid request.";
}
?>
