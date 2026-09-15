<?php
session_start();
require_once(__DIR__ . '/../db/connection.php');

$product_id = filter_input(INPUT_GET, 'product_id', FILTER_VALIDATE_INT);
$user_id = isset($_GET['user_id']) && $_GET['user_id'] !== 'null' ? $_GET['user_id'] : null;
$last_id = filter_input(INPUT_GET, 'last_id', FILTER_VALIDATE_INT) ?: 0;
$is_admin = isset($_GET['admin']) && $_GET['admin'] === 'true';

header('Content-Type: application/json');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!$product_id) {
    echo json_encode(['success' => false, 'error' => 'Invalid product ID']);
    exit;
}

try {
    if ($is_admin) {
        // Admin: get all messages for this product, optionally filtered by user_id or session_id
        if ($user_id) {
            $query = "SELECT * FROM chat_messages WHERE product_id = ? AND user_id = ? ORDER BY created_at ASC";
            $stmt = $connect->prepare($query);
            $stmt->bind_param("ii", $product_id, $user_id);
        } else {
            $query = "SELECT * FROM chat_messages WHERE product_id = ? AND session_id = ? ORDER BY created_at ASC";
            $stmt = $connect->prepare($query);
            $session_id = session_id();
            $stmt->bind_param("is", $product_id, $session_id);
        }
    } else {
        // User-specific query
        if ($user_id) {
            $query = "SELECT * FROM chat_messages WHERE product_id = ? AND (user_id = ? OR sender = 'agent') AND id > ? ORDER BY created_at ASC";
            $stmt = $connect->prepare($query);
            $stmt->bind_param("iii", $product_id, $user_id, $last_id);
        } else {
            $query = "SELECT * FROM chat_messages WHERE product_id = ? AND (session_id = ? OR sender = 'agent') AND id > ? ORDER BY created_at ASC";
            $stmt = $connect->prepare($query);
            $session_id = session_id();
            $stmt->bind_param("isi", $product_id, $session_id, $last_id);
        }
    }

    if (!$stmt) {
        echo json_encode([
            'success' => false,
            'error' => 'Prepare failed: ' . $connect->error
        ]);
        exit;
    }

    $stmt->execute();
    $result = $stmt->get_result();
    if (!$result) {
        echo json_encode([
            'success' => false,
            'error' => 'Query failed: ' . $stmt->error
        ]);
        exit;
    }
    $messages = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode([
        'success' => true,
        'messages' => $messages
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'mysqli_error' => isset($connect) ? $connect->error : null
    ]);
}
?>