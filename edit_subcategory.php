<?php
include 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subcategory_id'], $_POST['subcategory_name'], $_POST['category_id'])) {
    $subcategory_id = $_POST['subcategory_id'];
    $subcategory_name = $_POST['subcategory_name'];
    $category_id = $_POST['category_id'];

    if (updateSubcategory($subcategory_id, $subcategory_name, $category_id)) {
        echo "Subcategory updated successfully.";
    } else {
        echo "Failed to update subcategory.";
    }
} else {
    echo "Invalid request.";
}
?>
