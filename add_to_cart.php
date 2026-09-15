<?php
// add_to_cart.php
session_start();
require_once(__DIR__ . '/db/connection.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? '';
    $title = $_POST['title'] ?? '';
    $artist = $_POST['artist'] ?? '';
    $image = $_POST['image'] ?? '';
    $price = $_POST['price'] ?? '';
    // Remove all non-digit characters (no symbol, comma, or dot)
    $price = preg_replace('/\D/', '', $price);
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'guest';
    if ($product_id && $title && $artist && $price) {
        // Insert into cart table
        $stmt = $connect->prepare("INSERT INTO cart (user_id, product_id, title, artist, image, price) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssssss", $user_id, $product_id, $title, $artist, $image, $price);
            $stmt->execute();
            $stmt->close();
        }
        header('Location: https://iwalewagallery.com/cart');
        exit;
    }
    header('Location: https://iwalewagallery.com/cart');
    exit;
}
// If not POST, redirect to cart
header('Location: https://iwalewagallery.com/cart');
exit;