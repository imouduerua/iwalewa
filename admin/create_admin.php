<?php
// admin/create_admin.php
session_start();
require_once '../db/connection.php';
require_once 'mailer.php';

// Only allow super admin to create new admins
if (!isset($_SESSION['admin_email']) || $_SESSION['admin_email'] !== 'imouduerua@gmail.com') {
    header('Location: logina.php');
    exit();
}

$status = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $full_name = trim($_POST['full_name']);
    $role = isset($_POST['role']) ? $_POST['role'] : 'Admin';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $status = '<div class="alert alert-danger">Invalid email address.</div>';
    } else {
        // Check if email already exists
        $stmt = $connect->prepare("SELECT id FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $status = '<div class="alert alert-danger">Admin with this email already exists.</div>';
        } else {
            // Generate one-time token and expiry (valid for 1 hour)
            $token = bin2hex(random_bytes(32));
            $expiry = date('Y-m-d H:i:s', time() + 3600);
            $stmt2 = $connect->prepare("INSERT INTO admins (email, full_name, role, status, password_reset_token, token_expiry) VALUES (?, ?, ?, 'Pending', ?, ?)");
            $stmt2->bind_param("sssss", $email, $full_name, $role, $token, $expiry);
            if ($stmt2->execute()) {
                // Send email with one-time link using PHPMailer
                $link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) . "/set_admin_password.php?token=" . $token;
                $to = $email;
                $subject = "Set your admin password";
                $message = "Hello $full_name,\n\nYou have been added as an admin. Please set your password using the link below (valid for 1 hour):\n$link\n\nIf you did not expect this, please ignore this email.";
                $mail_result = send_admin_mail($to, $subject, $message);
                if ($mail_result === true) {
                    $status = '<div class="alert alert-success">Admin created! A one-time password setup link has been sent to the new admin. <br><small>(' . htmlspecialchars($email) . ')</small></div>';
                } else {
                    $status = '<div class="alert alert-warning">Admin created, but email could not be sent: ' . htmlspecialchars($mail_result) . '</div>';
                }
            } else {
                $status = '<div class="alert alert-danger">Error creating admin.</div>';
            }
            $stmt2->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow p-4">
                <h3 class="mb-4">Create New Admin</h3>
                <?= $status ?>
                <form method="POST">
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" id="role" name="role">
                            <option value="Admin">Admin</option>
                            <option value="Newsletter">Newsletter</option>
                            <option value="User">User</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Create Admin</button>
                </form>
                <a href="dashboarda.php" class="btn btn-link mt-3">Back to Dashboard</a>
            </div>
        </div>
    </div>
</div>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
