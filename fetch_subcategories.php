<?php
require_once 'functions.php';

if (isset($_GET['category_id'])) {
    $category_id = intval($_GET['category_id']);
    $subcategories = fetchSubcategoriesByCategory($category_id);
    echo json_encode($subcategories);
}
?>
