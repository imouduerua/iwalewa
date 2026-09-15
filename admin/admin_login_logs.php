<?php
// admin/admin_login_logs.php
session_start();
require_once '../db/connection.php';

// Only allow the specific admin
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in'] || !isset($_SESSION['admin_email']) || $_SESSION['admin_email'] !== 'imouduerua@gmail.com') {
    header('Location: logina.php');
    exit();
}

// Fetch logs
$stmt = $connect->prepare("SELECT l.id, l.admin_id, l.username, l.photo_path, l.login_time, a.email FROM admin_logins l LEFT JOIN admins a ON l.admin_id = a.id ORDER BY l.login_time DESC LIMIT 100");
$stmt->execute();
$stmt->bind_result($id, $admin_id, $username, $photo_path, $login_time, $admin_email);
$logs = [];
while ($stmt->fetch()) {
    $logs[] = [
        'id' => $id,
        'admin_id' => $admin_id,
        'username' => $username,
        'photo_path' => $photo_path,
        'login_time' => $login_time,
        'admin_email' => $admin_email
    ];
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login Logs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .log-photo { max-width: 80px; max-height: 60px; border-radius: 6px; }
        .table td, .table th { vertical-align: middle; }
    </style>
</head>
<body class="bg-light">
<div class="container my-5">
    <h2 class="mb-4">Admin Login Logs</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Email</th>
                    <th>Photo</th>
                    <th>Login Time</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= htmlspecialchars($log['id']) ?></td>
                    <td><?= htmlspecialchars($log['username']) ?></td>
                    <td>
                        <?php if (file_exists($log['photo_path'])): ?>
                            <img src="<?= htmlspecialchars($log['photo_path']) ?>" class="log-photo" alt="2FA Photo">
                        <?php else: ?>
                            <span class="text-muted">No photo</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($log['login_time']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <a href="dashboarda.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</div>
</body>
</html>
