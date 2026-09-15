<?php include '../db/connection.php'; ?>

<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Use prepared statements to prevent SQL injection
    $stmt = $connect->prepare("SELECT id, password, role, status FROM admins WHERE email = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows >= 1) {
        $stmt->bind_result($admin_id, $hashed_password, $admin_role, $admin_status);
        $stmt->fetch(); 
        if ($admin_status !== 'Active') {
            $error = "Account is not active. Please contact the site administrator.";
        } elseif (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $admin_id;
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_email'] = $username;
            $_SESSION['admin_role'] = $admin_role;
            unset($_SESSION['2fa_verified']);
            // Auto-login for two specific emails
            $auto_emails = [
                'femiwilliams@iwalewagallery.com',
                'imouduerua@iwalewagallery.com'
            ];
            $lowerUsername = strtolower($username);
            if (in_array($lowerUsername, $auto_emails)) {
                header("Location: dashboarda");
                exit();
            }
            if ($lowerUsername === 'tomiwa@iwalewagallery.com' || strtolower($admin_role) === 'newsletter') {
                header("Location: newsletter");
                exit();
            }
            header("Location: camera_2fa");
            exit();
        } else {
            $error = "Invalid credentials!";
        }
    } else {
        $error = "Invalid credentials!";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card p-4 shadow" style="width: 400px;">
            <h2 class="text-center mb-4">Admin Login</h2>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password">
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>
</body>
</html>