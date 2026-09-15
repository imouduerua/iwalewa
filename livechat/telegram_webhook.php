<?php
// Telegram Webhook for two-way chat
// Place this at: /iwalewa/livechat/telegram_webhook.php

// Set your bot token and (optionally) admin user ID
$botToken = "7968226443:AAGpvNsmnpB4Di8I011FjwG5mcC0ksCqqZs";

// Test if webhook is called at all
file_put_contents(__DIR__ . '/webhook_test.txt', date('c') . " | Webhook called\n", FILE_APPEND);

// Get the POST body from Telegram
$content = file_get_contents("php://input");
// Log the raw POST body for debugging
file_put_contents(__DIR__ . '/telegram_raw_post.txt', date('c') . " | " . $content . "\n", FILE_APPEND);
$update = json_decode($content, true);
// Log the full update for debugging
file_put_contents(__DIR__ . '/telegram_update_debug.txt', date('c') . " | " . var_export($update, true) . "\n", FILE_APPEND);

if (!$update) {
    http_response_code(400);
    exit('No update received');
}

// Extract message info
$message = $update['message'] ?? null;
if ($message) {
    $chat_id = $message['chat']['id'];
    $from = $message['from']['username'] ?? $message['from']['first_name'] ?? '';
    $text = $message['text'] ?? '';

    // Log the message (for debugging)
    file_put_contents(__DIR__ . '/telegram_log.txt', date('c') . " | $from ($chat_id): $text\n", FILE_APPEND);

    // --- Save the message to chat database as an admin reply ---
    require_once(__DIR__ . '/../db/connection.php');
    
    // Check for /reply command
    if (preg_match('/^\/reply\s+(\d+)\s+(\d+)\s+(.+)/i', $text, $matches)) {
        $product_id = (int)$matches[1];
        $user_id = (int)$matches[2];
        $message_text = trim($matches[3]);
        $session_id = null;
        $sender = 'agent';

        // Insert into chat_messages table
        $stmt = $connect->prepare("INSERT INTO chat_messages (product_id, user_id, session_id, sender, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("iisss", $product_id, $user_id, $session_id, $sender, $message_text);
        $stmt->execute();

        $reply = "Reply sent to user $user_id for product $product_id.";
    } else {
        $reply = "To reply to a user, use: /reply product_id user_id your message";
    }
    
    $url = "https://api.telegram.org/bot$botToken/sendMessage";
    $data = [
        'chat_id' => $chat_id,
        'text' => $reply
    ];
    file_get_contents($url . "?" . http_build_query($data));
}
