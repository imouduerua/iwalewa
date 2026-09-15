<?php
// blog_post.php - Single blog post page by slug
require_once __DIR__.'/db/connection.php';
require_once __DIR__.'/db/blog_migrations.php';
ensure_blog_tables($connect);
$slug = $_GET['slug'] ?? '';
$stmt = $connect->prepare("SELECT * FROM blog_posts WHERE slug=? LIMIT 1");
$stmt->bind_param("s", $slug);
$stmt->execute();
$res = $stmt->get_result();
$post = $res ? $res->fetch_assoc() : null;
$stmt->close();
if (!$post) { http_response_code(404); echo 'Post not found.'; exit; }
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta name="robots" content="noindex, nofollow">
    <meta name="robots" content="noindex, nofollow">
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($post['title']) ?> | Iwalewa Gallery Blog</title>
    <meta name="description" content="<?= htmlspecialchars(mb_strimwidth(strip_tags($post['content']),0,150,'...')) ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container py-4">
<a href="blog.php" class="btn btn-secondary mb-3" style="background:linear-gradient(90deg,#e31414,#89374a,#4f1322);border:none;">&larr; Back to Blog</a>
<h1><?= htmlspecialchars($post['title']) ?></h1>
<?php if($post['image']): ?>
  <img 
    src="<?php
      echo htmlspecialchars(
        preg_match('/^https?:\/\//', $post['image'])
          ? $post['image']
          : 'uploads/' . $post['image']
      );
    ?>"
    class="img-fluid mb-3" alt="<?= htmlspecialchars($post['title']) ?>" loading="lazy">
<?php endif; ?>
<div class="mb-3 text-muted">By <b><?= htmlspecialchars($post['author'] ?: 'Iwalewa Gallery') ?></b> | <?= date('M j, Y', strtotime($post['created_at'])) ?>.</div>
<div><?= nl2br(htmlspecialchars($post['content'])) ?></div>
<?php include 'components/footers.php';?>
</body>
</html>
