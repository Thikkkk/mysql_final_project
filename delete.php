<?php 
include 'db.php'; 

$type = $_GET['type'] ?? '';
$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    if ($type == 'category') {
        mysqli_query($conn, "DELETE FROM category WHERE category_id = $id");
    } elseif ($type == 'product') {
        mysqli_query($conn, "DELETE FROM product WHERE product_id = $id");
    }
}
header("Location: category.php");
exit();
?>