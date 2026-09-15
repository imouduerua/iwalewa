<?php
session_start();
require_once(__DIR__ . '/../db/connection.php');

// Validate CSRF token
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die(json_encode(['success' => false, 'error' => 'Invalid CSRF token']));
}

$product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
$user_id = isset($_POST['user_id']) && !empty($_POST['user_id']) ? $_POST['user_id'] : null;

if (!$product_id) {
    die(json_encode(['success' => false, 'error' => 'Invalid product ID']));
}

// File upload handling
if (!isset($_FILES['file'])) {
    die(json_encode(['success' => false, 'error' => 'No file uploaded']));
}

$file = $_FILES['file'];
$allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
$max_size = 5 * 1024 * 1024; // 5MB

if (!in_array($file['type'], $allowed_types)) {
    die(json_encode(['success' => false, 'error' => 'Invalid file type']));
}

if ($file['size'] > $max_size) {
    die(json_encode(['success' => false, 'error' => 'File too large (max 5MB)']));
}

// Create uploads/chat directory if it doesn't exist
$upload_dir = __DIR__ . '/uploads/chat/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Generate unique filename
$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = uniqid('chat_') . '.' . $ext;
$target_path = $upload_dir . $filename;
$db_file_path = 'livechat/uploads/chat/' . $filename;

// Determine sender (user or agent)
$sender = isset($_POST['sender']) && in_array($_POST['sender'], ['user', 'agent']) ? $_POST['sender'] : 'user';

if (move_uploaded_file($file['tmp_name'], $target_path)) {
    // For guests, store session ID instead of user_id
    $session_id = $user_id ? null : session_id();
    $stmt = $connect->prepare("
        INSERT INTO chat_messages 
        (product_id, user_id, session_id, sender, message, file_path, original_filename, created_at)
        VALUES (?, ?, ?, ?, '', ?, ?, NOW())
    ");
    $message = 'File attachment: ' . $file['name'];
    $stmt->bind_param("iissss", $product_id, $user_id, $session_id, $sender, $db_file_path, $file['name']);
    $success = $stmt->execute();
    echo json_encode([
        'success' => $success,
        'file_path' => $db_file_path,
        'original_filename' => $file['name'],
        'error' => $success ? null : $connect->error
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'File upload failed']);
}
?>