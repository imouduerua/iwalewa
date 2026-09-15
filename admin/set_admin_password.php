<?php
// admin/set_admin_password.php
require_once '../db/connection.php';
$token = isset($_GET['token']) ? $_GET['token'] : '';
$status = '';
$show_form = false;
if ($token) {
    $stmt = $connect->prepare("SELECT id, email, token_expiry FROM admins WHERE password_reset_token = ? AND status = 'Pending'");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 1) {
        $stmt->bind_result($admin_id, $email, $token_expiry);
        $stmt->fetch();
        if (strtotime($token_expiry) > time()) {
            $show_form = true;
        } else {
            $status = '<div class="alert alert-danger">This link has expired.</div>';
        }
    } else {
        $status = '<div class="alert alert-danger">Invalid or already used link.</div>';
    }
    $stmt->close();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['token'])) {
    $token = $_POST['token'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    if (strlen($password) < 6) {
        $status = '<div class="alert alert-danger">Password must be at least 6 characters.</div>';
        $show_form = true;
    } elseif ($password !== $confirm) {
        $status = '<div class="alert alert-danger">Passwords do not match.</div>';
        $show_form = true;
    } else {
        $stmt = $connect->prepare("SELECT id FROM admins WHERE password_reset_token = ? AND status = 'Pending'");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 1) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt->bind_result($admin_id);
            $stmt->fetch();
            $stmt->close();
            $stmt2 = $connect->prepare("UPDATE admins SET password = ?, password_reset_token = NULL, token_expiry = NULL, status = 'Active' WHERE id = ?");
            $stmt2->bind_param("si", $hashed, $admin_id);
            if ($stmt2->execute()) {
                $status = '<div class="alert alert-success">Password set successfully! You can now <a href="logina.php">login</a>.</div>';
            } else {
                $status = '<div class="alert alert-danger">Error updating password.</div>';
            }
            $stmt2->close();
        } else {
            $status = '<div class="alert alert-danger">Invalid or already used link.</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Admin Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow p-4">
                <h3 class="mb-4">Set Your Password</h3>
                <?= $status ?>
                <?php if ($show_form): ?>
                <form method="POST">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                    <div class="mb-3">
                        <label for="password" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Set Password</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>
