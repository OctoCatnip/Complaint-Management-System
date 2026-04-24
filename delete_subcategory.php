<?php
include 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subcategory_id'])) {
    $subcategory_id = $_POST['subcategory_id'];

    if (deleteSubcategory($subcategory_id)) {
        echo "Subcategory deleted successfully.";
    } else {
        echo "Failed to delete subcategory.";
    }
} else {
    echo "Invalid request.";
}
?>
