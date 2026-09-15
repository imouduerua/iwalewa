<?php
// admin/get_alerts.php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../db/connection.php';
if (!$connect) {
    echo json_encode([]);
    exit;
}

function safeQuery(mysqli $connect, string $sql) {
    try {
        return $connect->query($sql);
    } catch (mysqli_sql_exception $e) {
        return false;
    }
}

// Handle mark as read (single)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'markRead' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    safeQuery($connect, "UPDATE notifications SET `read`=1 WHERE id=$id");
    echo json_encode(['success' => true]);
    exit;
}
// Handle mark all as read
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'markAllRead') {
    safeQuery($connect, "UPDATE notifications SET `read`=1 WHERE `read`=0");
    echo json_encode(['success' => true]);
    exit;
}

// Fetch latest 20 notifications
$alerts = [];
$res = safeQuery($connect, "SELECT id, type, message, `read`, created_at FROM notifications ORDER BY created_at DESC LIMIT 20");
if ($res && $res !== false) {
    while ($row = $res->fetch_assoc()) {
        $alerts[] = [
            'id' => (int)$row['id'],
            'type' => $row['type'],
            'message' => $row['message'],
            'read' => (bool)$row['read'],
            'created_at' => $row['created_at']
        ];
    }
}
echo json_encode($alerts);
