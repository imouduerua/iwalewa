<?php
// filepath: c:/xampp/htdocs/iwalewa/end_chat.php
// Endpoint to end a chat: move all chat messages for a session to ended_chats as a single grouped message, then delete from chat_messages
require_once __DIR__ . '/db/connection.php';
header('Content-Type: application/json');

$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;

if (!$product_id || !$user_id) {
    echo json_encode(['success' => false, 'error' => 'Missing product_id or user_id']);
    exit;
}

// Fetch all messages for this session
$stmt = $connect->prepare("SELECT sender, message, sent_at FROM chat_messages WHERE product_id=? AND user_id=? ORDER BY sent_at ASC");
$stmt->bind_param('ii', $product_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$messages = [];
$times = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row['sender'] . ': ' . $row['message'];
    $times[] = $row['sent_at'];
}
$stmt->close();

if (empty($messages)) {
    echo json_encode(['success' => false, 'error' => 'No messages found for this session']);
    exit;
}

$grouped_message = implode(' / ', $messages);
$grouped_times = implode(' / ', $times);
$ended_at = date('Y-m-d H:i:s');

// Insert into ended_chats as a single row
$insert = $connect->prepare("INSERT INTO ended_chats (product_id, user_id, grouped_message, grouped_times, ended_at) VALUES (?, ?, ?, ?, ?)");
$insert->bind_param('iisss', $product_id, $user_id, $grouped_message, $grouped_times, $ended_at);
$ok = $insert->execute();
$insert->close();

if ($ok) {
    // Delete from chat_messages
    $del = $connect->prepare("DELETE FROM chat_messages WHERE product_id=? AND user_id=?");
    $del->bind_param('ii', $product_id, $user_id);
    $del->execute();
    $del->close();
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to insert into ended_chats']);
}
