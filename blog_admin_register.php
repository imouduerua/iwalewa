<?php
// blog_admin_register.php - Register a new admin for blog_edit.php
require_once __DIR__.'/db/connection.php';

// Create table if not exists
$connect->query("CREATE TABLE IF NOT EXISTS blog_admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    if (strlen($username) < 3 || strlen($password) < 6) {
        $message = 'Username must be at least 3 chars and password at least 6 chars.';
    } else {
        $stmt = $connect->prepare("INSERT INTO blog_admins (username, password_hash) VALUES (?, ?)");
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt->bind_param('ss', $username, $hash);
        if ($stmt->execute()) {
            $message = 'Admin registered successfully!';
        } else {
            $message = 'Error: Username may already exist.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="robots" content="noindex, nofollow">
    <meta charset="UTF-8">
    <title>Register Blog Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container py-5">
<h2>Register Blog Admin</h2>
<?php if ($message): ?>
  <div class="alert alert-info"> <?= htmlspecialchars($message) ?> </div>
<?php endif; ?>
<form method="post" class="mx-auto" style="max-width:400px;">
    <div class="mb-3">
        <label>Username</label>
        <input class="form-control" name="username" required minlength="3">
    </div>
    <div class="mb-3">
        <label>Password</label>
        <input class="form-control" name="password" type="password" required minlength="6">
    </div>
    <button class="btn btn-success w-100">Register</button>
</form>
</body>
</html>
