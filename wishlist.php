<?php
// wishlist.php - Handles add/remove wishlist actions (AJAX)
require_once 'db/connection.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'error' => 'not_logged_in']);
    exit;
}

$user = $_SESSION['username'];
$artworkId = isset($_POST['artwork_id']) ? (int)$_POST['artwork_id'] : 0;
$action = $_POST['action'] ?? '';

if (!$artworkId || !in_array($action, ['add', 'remove'])) {
    echo json_encode(['success' => false, 'error' => 'invalid_request']);
    exit;
}

// Get user id
$userRes = $connect->prepare('SELECT id FROM users WHERE email = ?');
$userRes->bind_param('s', $user);
$userRes->execute();
$userRes->bind_result($userId);
$userRes->fetch();
$userRes->close();
if (!$userId) {
    echo json_encode(['success' => false, 'error' => 'user_not_found']);
    exit;
}

// Create wishlist table if not exists
$connect->query('CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    artwork_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY (user_id, artwork_id)
)');

if ($action === 'add') {
    $stmt = $connect->prepare('INSERT IGNORE INTO wishlist (user_id, artwork_id) VALUES (?, ?)');
    $stmt->bind_param('ii', $userId, $artworkId);
    $stmt->execute();
    $stmt->close();
    echo json_encode(['success' => true, 'action' => 'added']);
    exit;
} elseif ($action === 'remove') {
    $stmt = $connect->prepare('DELETE FROM wishlist WHERE user_id = ? AND artwork_id = ?');
    $stmt->bind_param('ii', $userId, $artworkId);
    $stmt->execute();
    $stmt->close();
    echo json_encode(['success' => true, 'action' => 'removed']);
    exit;
}

echo json_encode(['success' => false, 'error' => 'unknown']);
