<?php
session_start();
include '../db/connection.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Check if required fields are provided
if (!isset($_POST['admin_id']) || !isset($_POST['new_password'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$adminId = intval($_POST['admin_id']);
$newPassword = $_POST['new_password'];

// Validate password length
if (strlen($newPassword) < 8) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters']);
    exit;
}

// Hash the password
$hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

// Update the password in database
$stmt = $connect->prepare("UPDATE admins SET password = ? WHERE id = ?");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $connect->error]);
    exit;
}

$stmt->bind_param("si", $hashedPassword, $adminId);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Password updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update password']);
}

$stmt->close();
?>
