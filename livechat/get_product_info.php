<?php
require_once(__DIR__ . '/../db/connection.php');

$product_id = filter_input(INPUT_GET, 'product_id', FILTER_VALIDATE_INT);

if (!$product_id) {
    die(json_encode(['success' => false, 'error' => 'Invalid product ID']));
}

$stmt = $connect->prepare("
    SELECT title, image, artist 
    FROM artworks 
    WHERE id = ?
");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $product = $result->fetch_assoc();
    echo json_encode([
        'success' => true,
        'title' => $product['title'],
        'image' => $product['image'],
        'artist' => $product['artist']
    ]);
} else {
    echo json_encode([
        'success' => false,
        'error' => 'Product not found'
    ]);
}
?>