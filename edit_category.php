<?php
include 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['category_id'], $_POST['category_name'])) {
    $category_id = $_POST['category_id'];
    $category_name = $_POST['category_name'];

    if (updateCategory($category_id, $category_name)) {
        echo "Category updated successfully.";
    } else {
        echo "Failed to update category.";
    }
} else {
    echo "Invalid request.";
}
?>
