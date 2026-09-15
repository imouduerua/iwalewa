<?php
// admin/notifications.php
session_start();
include '../db/connection.php';

// Security check (uncomment if needed)
// if (!isset($_SESSION['admin_logged_in'])) {
//     header('Location: login.php');
//     exit;
// }

include 'header.php';
include 'sidebar.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Notifications | Iwalewa Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        .notif-user { background: #e9fbe9; }
        .notif-artist { background: #fffbe9; }
        .notif-product { background: #e9f4fb; }
        .notif-chat { background: #f3f3f3; }
        .notif-order { background: #fbe9f0; }
        .notif-failed { background: #fdeaea; color: #b02a37; font-weight: 500; }
        .notif-icon { width: 32px; display: inline-block; text-align: center; }
    </style>
</head>
<body class="container-fluid">
<div class="container py-4">
    <h2 class="mb-4">All Notifications</h2>
    <div class="list-group">
    <?php
    $tableCheck = $connect->query("SHOW TABLES LIKE 'notifications'");
    if (!$tableCheck || $tableCheck->num_rows === 0) {
        echo '<div class="alert alert-warning">Notification data is not available because the notifications table is missing.</div>';
    } else {
        $res = $connect->query("SELECT id, type, message, `read`, created_at FROM notifications ORDER BY created_at DESC LIMIT 50");
        while ($row = $res->fetch_assoc()) {
            $icon = '<i class="fas fa-info-circle text-primary notif-icon"></i>';
            $bg = '';
            if($row['type'] === 'user') { $icon = '<i class="fas fa-user-plus text-success notif-icon"></i>'; $bg = 'notif-user'; }
            if($row['type'] === 'artist') { $icon = '<i class="fas fa-paint-brush text-warning notif-icon"></i>'; $bg = 'notif-artist'; }
            if($row['type'] === 'product') { $icon = '<i class="fas fa-box text-info notif-icon"></i>'; $bg = 'notif-product'; }
            if($row['type'] === 'chat') { $icon = '<i class="fas fa-comments text-secondary notif-icon"></i>'; $bg = 'notif-chat'; }
            if($row['type'] === 'order') { $icon = '<i class="fas fa-shopping-cart text-danger notif-icon"></i>'; $bg = (strpos($row['message'],'Failed')!==false ? 'notif-failed' : 'notif-order'); }
            $readClass = $row['read'] ? '' : 'fw-bold';
            echo "<div class='list-group-item d-flex align-items-center $bg mb-2 $readClass'>"
                . "$icon"
                . "<div class='flex-fill ms-2'><div>" . $row['message'] . "</div><div class='small text-muted'>" . $row['created_at'] . "</div></div>"
                . "</div>";
        }
    }
    ?>
    </div>
</div>
</body>
</html>
