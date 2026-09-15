<?php
require_once '../db/connection.php';
header('Content-Type: application/json');

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request.']);
    exit;
}

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'error' => 'Invalid email address.']);
    exit;
}

// Check if already subscribed
$stmt = $connect->prepare('SELECT id FROM newsletter_subscribers WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo json_encode(['success' => false, 'error' => 'You are already subscribed.']);
    $stmt->close();
    exit;
}
$stmt->close();

// Insert new subscriber
$stmt = $connect->prepare('INSERT INTO newsletter_subscribers (email) VALUES (?)');
if ($stmt) {
    $stmt->bind_param('s', $email);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Database error.']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'error' => 'Database error.']);
}
