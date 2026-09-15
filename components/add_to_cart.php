<?php
// add_to_cart.php
session_start();
require_once(__DIR__ . '/../db/connection.php');

// Simple logger helper for this endpoint
function atc_log($msg) {
    $logDir = __DIR__ . '/../uploads';
    if (!is_dir($logDir)) @mkdir($logDir, 0755, true);
    $logFile = $logDir . '/add_to_cart.log';
    $entry = "[" . date('Y-m-d H:i:s') . "] " . $msg . PHP_EOL;
    @file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? '';
    $title = $_POST['title'] ?? '';
    $artist = $_POST['artist'] ?? '';
    $image = $_POST['image'] ?? '';
    $price = $_POST['price'] ?? '';
    // Optionally get user_id from session if available
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'guest';

    // Detect AJAX requests so we can return JSON instead of redirecting
    $isAjax = false;
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        $isAjax = true;
    }
    if (!$isAjax && isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) {
        $isAjax = true;
    }

    // Basic validation
    if (!$product_id || $price === '') {
        $err = 'Missing product_id or price';
        atc_log('ERROR: ' . $err . ' ; POST keys: ' . implode(',', array_keys($_POST)) . ' ; REMOTE_ADDR=' . ($_SERVER['REMOTE_ADDR'] ?? '')); 
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => $err]);
            exit;
        }
        header('Location: /iwalewa/admin/dashboarda');
        exit;
    }

    // Normalize price (allow decimals)
    $price = preg_replace('/[^0-9.\-]/', '', $price);

    $item = [
        'product_id' => $product_id,
        'title' => $title,
        'artist' => $artist,
        'image' => $image,
        'price' => $price
    ];
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    // Overwrite session cart for this user/product
    $found = false;
    foreach ($_SESSION['cart'] as $idx => $cartItem) {
        if ($cartItem['product_id'] == $product_id) {
            $_SESSION['cart'][$idx] = $item;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $_SESSION['cart'][] = $item;
    }
    // Insert or update in database — match cart schema: user_id, product_id, title, artist, image, price, created_at
    $sql = "INSERT INTO cart (user_id, product_id, title, artist, image, price, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW()) ON DUPLICATE KEY UPDATE title=VALUES(title), artist=VALUES(artist), image=VALUES(image), price=VALUES(price)";
    $stmt = $connect->prepare($sql);
    if ($stmt) {
        // bind as strings: user_id, product_id, title, artist, image, price
        $stmt->bind_param("ssssss", $user_id, $product_id, $title, $artist, $image, $price);
        if (!$stmt->execute()) {
            $err = 'DB error: ' . $stmt->error;
            atc_log('ERROR: ' . $err . ' ; params=' . json_encode([$user_id, $product_id, $title, $artist, $image, $price]));
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'error' => $err]);
                $stmt->close();
                exit;
            }
        } else {
            // success
            atc_log('SUCCESS: Added product_id=' . $product_id . ' for user=' . $user_id . ' price=' . $price);
        }
        $stmt->close();
    } else {
        $err = 'DB prepare error: ' . $connect->error;
        atc_log('ERROR: ' . $err . ' ; sql=' . $sql);
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => $err]);
            exit;
        }
    }

    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
        exit;
    }

    header('Location: /iwalewa/admin/dashboarda');
    exit;
}
// If not POST, redirect to cart
header('Location: /iwalewa/admin/dashboarda');
exit;
