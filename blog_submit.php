<?php
ob_start();
session_start();
require_once __DIR__.'/db/connection.php';
require_once __DIR__.'/db/blog_migrations.php';
ensure_blog_tables($connect);

if (empty($_SESSION['user_id'])) {
  $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
  $loginUrl = ($basePath === '' ? '' : $basePath) . '/login-user/login.php';
  $redirectTarget = rawurlencode($_SERVER['REQUEST_URI']);
  $loginRedirect = $loginUrl . '?redirect=' . $redirectTarget;
  header('Location: ' . $loginRedirect, true, 302);
  echo '<!DOCTYPE html><html><head><meta http-equiv="refresh" content="0;url=' . htmlspecialchars($loginRedirect, ENT_QUOTES, 'UTF-8') . '" /></head><body><script>window.location.href = ' . json_encode($loginRedirect) . ';</script></body></html>';
  exit;
}

$userId = $_SESSION['user_id'];
$userEmail = $_SESSION['username'] ?? '';
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $fullName = trim($_POST['full_name'] ?? '');
    $penName = trim($_POST['pen_name'] ?? $fullName ?: 'Anonymous');
    $content = trim($_POST['content'] ?? '');
    $category = trim($_POST['category'] ?? '');

    if ($title === '') {
        $errors[] = 'Please enter a title.';
    }
    if ($fullName === '') {
        $errors[] = 'Please enter your full name.';
    }
    if ($content === '') {
        $errors[] = 'Please enter your article content.';
    }

    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['tmp_name']) {
        $imagePath = save_blog_image($_FILES['image']);
        if ($imagePath === false) {
            $errors[] = 'Unable to save the image. Use a JPG, PNG, WEBP, or GIF file under 5MB.';
        }
    }

    if (empty($errors)) {
        $slug = generate_blog_slug($connect, $title);
        $stmt = $connect->prepare("INSERT INTO blog_submissions (user_id, author_email, author_name, full_name, title, slug, content, image, category, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param('issssssss', $userId, $userEmail, $penName, $fullName, $title, $slug, $content, $imagePath, $category);
        if ($stmt->execute()) {
            $success = true;
        } else {
            $errors[] = 'Unable to submit your story. Please try again later.';
        }
        // Notify admins of new submission, only if mail dependencies are present
        if ($success) {
          $adminMailerPath = __DIR__ . '/admin/mailer.php';
          $vendorAutoload = __DIR__ . '/vendor/autoload.php';
          if (file_exists($adminMailerPath) && file_exists($vendorAutoload)) {
            require_once $adminMailerPath;
          }
          if (file_exists(__DIR__ . '/admin/admin_config.php')) {
            require_once __DIR__ . '/admin/admin_config.php';
          }
          $siteHost = $_SERVER['HTTP_HOST'] ?? 'localhost';
          $reviewUrl = (isset($_SERVER['REQUEST_SCHEME']) ? $_SERVER['REQUEST_SCHEME'] : 'http') . '://' . $siteHost . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . "/admin/blog_submissions_review.php?action=view&id=" . $stmt->insert_id;
          $subject = "New blog submission: " . $title;
          $body = "A new blog submission has been received:\n\n" .
              "Title: " . $title . "\n" .
              "Author: " . ($fullName ?: $penName) . "\n" .
              "Email: " . ($userEmail ?: 'N/A') . "\n\n" .
              "Review it here: " . $reviewUrl . "\n";
          if (!empty($adminNotificationEmails) && function_exists('send_admin_mail')) {
            foreach ($adminNotificationEmails as $to) {
              send_admin_mail($to, $subject, $body);
            }
          }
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
    <?php include 'components/head.php';?>
    <link rel="icon" href="https://iwalewagallery.com/pics/iwalewa_gallery_of_arts.png" type="image/png">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/carousel/carousel.thumbs.css"/>
   
</head>
<body class="container-fluid" style="font-family: 'Commissioner';">
  <?php include 'components/header.php'; ?>
  <div class="row mx-5 hero rounded-4 p-4 shadow-sm">
    <div class="col-md-8 mx-auto">
      <h1 class="h2">Share your art story</h1>
      <p class="lead">Submit your blog draft for review. We will review the best articles and publish them on the Iwalewa Gallery blog.</p>

      <?php if ($success): ?>
        <div class="alert alert-success">Thank you! Your blog story has been submitted for review.</div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error) { echo '<li>' . htmlspecialchars($error) . '</li>'; } ?></ul></div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" value="<?= htmlspecialchars($userEmail) ?>" disabled>
        </div>
        <div class="mb-3">
          <label class="form-label">Full Name *</label>
          <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($fullName ?? '') ?>" placeholder="Your full name" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Pen Name (optional)</label>
          <input type="text" name="pen_name" class="form-control" value="<?= htmlspecialchars($penName ?? '') ?>" placeholder="How you want to be credited (leave blank to use full name)">
        </div>
        <div class="mb-3">
          <label class="form-label">Article title</label>
          <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($title ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Category</label>
          <input type="text" name="category" class="form-control" value="<?= htmlspecialchars($category ?? '') ?>" placeholder="e.g. Art, Culture, Exhibitions">
        </div>
        <div class="mb-3">
          <label class="form-label">Content</label>
          <textarea name="content" class="form-control" rows="12" required><?= htmlspecialchars($content ?? '') ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Optional image</label>
          <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        <button class="btn btn-primary">Submit for Review</button>
      </form>
      <p class="text-muted small mt-3">You must be logged in to submit. If you do not have an account, sign in or register first.</p>
    </div>
  </div>
  <?php include 'components/footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
