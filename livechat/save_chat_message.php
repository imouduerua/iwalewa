<?php
session_start();
require_once(__DIR__ . '/../db/connection.php');

// Validate CSRF token
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die(json_encode(['success' => false, 'error' => 'Invalid CSRF token']));
}

$product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
$user_id = isset($_POST['user_id']) && !empty($_POST['user_id']) ? $_POST['user_id'] : null;
$message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);
$sender = isset($_POST['sender']) ? $_POST['sender'] : 'user'; // This should be 'agent' for admin messages

// For admin messages, force sender to 'agent'
if (isset($_POST['admin']) && $_POST['admin'] === 'true') {
    $sender = 'agent';
}

if (!$product_id || empty($message)) {
    die(json_encode(['success' => false, 'error' => 'Invalid input']));
}

// For guests, store session ID instead of user_id
$session_id = ($user_id || $sender === 'agent') ? null : session_id();

$stmt = $connect->prepare("
    INSERT INTO chat_messages 
    (product_id, user_id, session_id, sender, message, created_at)
    VALUES (?, ?, ?, ?, ?, NOW())
");
$stmt->bind_param("iisss", $product_id, $user_id, $session_id, $sender, $message);
$success = $stmt->execute();

// Get the inserted message to return to client
if ($success) {
    $message_id = $connect->insert_id;
    $stmt = $connect->prepare("
        SELECT id, sender, message, file_path, original_filename, created_at 
        FROM chat_messages 
        WHERE id = ?
    ");
    $stmt->bind_param("i", $message_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $new_message = $result->fetch_assoc();
}

// Send WhatsApp notification to admin using CallMeBot
function sendWhatsAppToAdmin($msg) {
    $phone = "2348075345378"; // e.g. 2348012345678 (country code, no + or spaces)
    $apikey = "1103732"; // Your CallMeBot API key
    $url = "https://api.callmebot.com/whatsapp.php?phone=$phone&text=" . urlencode($msg) . "&apikey=$apikey";
    // Use file_get_contents or curl
    @file_get_contents($url);
}

// Send Telegram notification to admin
function sendTelegramToAdmin($msg) {
    $botToken = "7968226443:AAGpvNsmnpB4Di8I011FjwG5mcC0ksCqqZs"; // Replace with your full Telegram bot token
    $chatId = "7796552508"; // Replace with your Telegram user ID
    $url = "https://api.telegram.org/bot$botToken/sendMessage";
    $data = [
        'chat_id' => $chatId,
        'text' => $msg
    ];
    // Use file_get_contents or curl
    @file_get_contents($url . "?" . http_build_query($data));
}

if ($success && $sender !== 'agent') {
    // Compose a short message for WhatsApp
    $whatsappMsg = "New Livechat: " . ($user_id ? "User $user_id" : "Guest") . "\nProduct: $product_id\nMessage: $message";
    sendWhatsAppToAdmin($whatsappMsg);
    // Compose a short message for Telegram
    $telegramMsg = "New Livechat: " . ($user_id ? "User $user_id" : "Guest") . "\nProduct: $product_id\nMessage: $message";
    sendTelegramToAdmin($telegramMsg);
}

echo json_encode([
    'success' => $success,
    'message' => $success ? $new_message : null,
    'error' => $success ? null : $connect->error
]);
?>