<?php
require_once '../db/connection.php';

if (isset($_GET['id'])) {
    // First get product to delete image if exists
    // $stmt = $connect->prepare("SELECT image FROM artworks WHERE id = ?");
    // $stmt->execute([$_GET['id']]);
    // $product = $stmt->fetch();
    
    // if ($product && $product['image'] && file_exists("../uploads/{$product['image']}")) {
    //     unlink("../uploads/{$product['image']}");
    // }
    
    // Delete from database
    $stmt = $connect->prepare("DELETE FROM artworks WHERE id = ?");
    $stmt->execute([$_GET['id']]);
}

header("Location: producta");
exit;
?>