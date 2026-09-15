<?php
require_once '../db/connection.php';

header('Content-Type: application/json');

if (!isset($_POST['id']) || !isset($_POST['is_sold'])) {
    echo json_encode(['success' => false, 'error' => 'Missing parameters']);
    exit;
}

$id = intval($_POST['id']);
$is_sold = intval($_POST['is_sold']);

$stmt = $connect->prepare("UPDATE artworks SET is_sold = ? WHERE id = ?");
$stmt->bind_param("ii", $is_sold, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $connect->error]);
}

$stmt->close();
?>
