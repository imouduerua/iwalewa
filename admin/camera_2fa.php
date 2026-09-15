<?php
// admin/camera_2fa.php
session_start();
require_once '../db/connection.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: logina.php');
    exit();
}
if (isset($_SESSION['admin_role']) && strtolower($_SESSION['admin_role']) === 'newsletter') {
    header('Location: newsletter');
    exit();
}
if (isset($_SESSION['admin_email']) && strtolower($_SESSION['admin_email']) === 'tomiwa@iwalewagallery.com') {
    header('Location: newsletter');
    exit();
}
// Save photo if posted
$status = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['photo'])) {
    $data = $_POST['photo'];
    if (preg_match('/^data:image\/(png|jpeg);base64,/', $data)) {
        $data = substr($data, strpos($data, ',') + 1);
        $data = base64_decode($data);
        $filename = '../uploads/newsletter/2fa_' . $_SESSION['user_id'] . '_' . date('Ymd_His') . '.png';
        file_put_contents($filename, $data);
        $_SESSION['2fa_verified'] = true;

        // Save login session to admin_logins table
        $admin_id = $_SESSION['user_id'];
        $admin_email = isset($_SESSION['admin_email']) ? $_SESSION['admin_email'] : '';
        $photo_path = $filename;
        $login_time = date('Y-m-d H:i:s');
        if ($admin_id && $admin_email && $photo_path) {
            $stmt = $connect->prepare("INSERT INTO admin_logins (admin_id, username, photo_path, login_time) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $admin_id, $admin_email, $photo_path, $login_time);
            $stmt->execute();
            $stmt->close();
        }

        $role = $_SESSION['admin_role'] ?? '';
        if ($role === 'Newsletter') {
            header('Location: newsletter');
        } else {
            header('Location: dashboarda');
        }
        exit();
    } else {
        $status = '<div class="alert alert-danger">Invalid image data.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Camera 2FA | Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card p-4 shadow" style="width: 400px;">
      <h2 class="text-center mb-3">Camera 2FA</h2>
      <p class="text-center">For security, please allow camera access and take a photo to complete login.</p>
      <!-- <p>if camera's not working then click the<a href="newsletter" class="text-center">link</a></p> -->
      <?= $status ?>
      <div id="camera-area" class="mb-3 text-center">
        <video id="video" width="320" height="240" autoplay style="border-radius:8px;"></video><br>
        <button id="snap" class="btn btn-primary mt-2">Take Photo</button>
        <canvas id="canvas" width="320" height="240" style="display:none;"></canvas>
      </div>
      <form id="photoForm" method="POST" style="display:none;">
        <input type="hidden" name="photo" id="photoInput">
        <button type="submit" class="btn btn-success w-100">Continue to Dashboard</button>
      </form>
    </div>
  </div>
  <script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const snap = document.getElementById('snap');
    const photoForm = document.getElementById('photoForm');
    const photoInput = document.getElementById('photoInput');
    navigator.mediaDevices.getUserMedia({ video: true })
      .then(stream => { video.srcObject = stream; })
      .catch(err => { document.getElementById('camera-area').innerHTML = '<div class="alert alert-danger">Camera access denied. 2FA required.</div>'; });
    snap.onclick = function(e) {
      e.preventDefault();
      canvas.getContext('2d').drawImage(video, 0, 0, 320, 240);
      const dataUrl = canvas.toDataURL('image/png');
      photoInput.value = dataUrl;
      photoForm.style.display = 'block';
      snap.style.display = 'none';
      video.style.display = 'none';
      canvas.style.display = 'block';
    };
  </script>
</body>
</html>
