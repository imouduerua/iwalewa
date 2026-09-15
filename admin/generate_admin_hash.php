<?php
// Run this file in your browser to generate a hashed password for your admin account.
if (isset($_POST['password'])) {
    $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    echo '<div style="font-family:monospace;font-size:1.2em;">';
    echo '<strong>Hashed Password:</strong><br><textarea style="width:100%" rows="2">' . htmlspecialchars($hash) . '</textarea>';
    echo '<br><a href="' . htmlspecialchars($_SERVER['PHP_SELF']) . '">Back</a></div>';
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Generate Admin Password Hash</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
  <h2>Generate Hashed Password</h2>
  <form method="POST" class="mb-3" style="max-width:400px;">
    <div class="mb-3">
      <label class="form-label">Enter New Password</label>
      <input type="text" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Generate Hash</button>
  </form>
</body>
</html>
