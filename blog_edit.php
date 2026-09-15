<?php
// blog_edit.php - Secure blog editor for digital marketer

session_start();
require_once __DIR__.'/db/connection.php';
require_once __DIR__.'/db/blog_migrations.php';
ensure_blog_tables($connect);
require_once __DIR__.'/admin/config_cloudinary.php';



// --- Login logic using blog_admins table ---
if (!isset($_SESSION['blog_logged_in'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user'], $_POST['pass'])) {
        $user = trim($_POST['user']);
        $pass = $_POST['pass'];
        $stmt = $connect->prepare("SELECT password_hash FROM blog_admins WHERE username=? LIMIT 1");
        $stmt->bind_param('s', $user);
        $stmt->execute();
        $stmt->bind_result($hash);
        if ($stmt->fetch() && password_verify($pass, $hash)) {
            $_SESSION['blog_logged_in'] = true;
            $_SESSION['blog_admin_user'] = $user;
            $stmt->close();
            header('Location: blog_edit.php');
            exit;
        } else {
            $error = 'Invalid credentials';
        }
        $stmt->close();
    }
    echo '<!DOCTYPE html><html><head><title>Blog Login</title><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"></head><body class="container py-5">';
    if (!empty($error)) echo '<div class="alert alert-danger">'.$error.'</div>';
    echo '<form method="post" class="mx-auto" style="max-width:400px;"><h3>Blog Editor Login</h3><input class="form-control mb-2" name="user" placeholder="Username" required><input class="form-control mb-2" name="pass" type="password" placeholder="Password" required><button class="btn btn-primary w-100">Login</button></form></body></html>';
    exit;
}

// --- Logout ---
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: blog_edit.php');
    exit;
}

// --- Handle new/edit post ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'], $_POST['content'])) {
    $title = trim($_POST['title']);
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $title));
    $content = $_POST['content'];
    $author = isset($_SESSION['blog_admin_user']) ? $_SESSION['blog_admin_user'] : 'Marketer';
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['tmp_name']) {
        // Upload to Cloudinary
        try {
            $uploadResult = $cloudinary->uploadApi()->upload(
                $_FILES['image']['tmp_name'],
                [
                    'folder' => 'iwalewa/blog',
                    'resource_type' => 'image',
                    'quality' => 'auto',
                    'format' => 'auto',
                    'width' => 1200,
                    'height' => 1200,
                    'crop' => 'limit'
                ]
            );
            $image = $uploadResult['secure_url'] ?? null;
        } catch (Exception $e) {
            $image = null;
            // Output error for debugging
            echo '<div class="alert alert-danger">Cloudinary upload error: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
    }
    if (!empty($_POST['id'])) {
        // Update
        $stmt = $connect->prepare("UPDATE blog_posts SET title=?, slug=?, content=?, image=IFNULL(?,image), category=?, updated_at=NOW() WHERE id=?");
        $stmt->bind_param("sssssi", $title, $slug, $content, $image, $_POST['category'], $_POST['id']);
        $stmt->execute();
        $stmt->close();
    } else {
        // Insert
        $stmt = $connect->prepare("INSERT INTO blog_posts (title, slug, content, image, author, category) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $title, $slug, $content, $image, $author, $_POST['category']);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: blog_edit.php');
    exit;
}

// --- Delete post ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $connect->query("DELETE FROM blog_posts WHERE id=$id");
    header('Location: blog_edit.php');
    exit;
}

// --- Approve submitted blog for publish ---
if (isset($_GET['approve_submission'])) {
    $submissionId = intval($_GET['approve_submission']);
    $stmt = $connect->prepare("SELECT * FROM blog_submissions WHERE id = ? AND status = 'pending' LIMIT 1");
    $stmt->bind_param('i', $submissionId);
    $stmt->execute();
    $submissionResult = $stmt->get_result();
    $submission = $submissionResult ? $submissionResult->fetch_assoc() : null;
    $stmt->close();

    if ($submission) {
        $stmt = $connect->prepare("INSERT INTO blog_posts (title, slug, content, image, author, category, status) VALUES (?, ?, ?, ?, ?, ?, 'published')");
        $stmt->bind_param('ssssss', $submission['title'], $submission['slug'], $submission['content'], $submission['image'], $submission['author_name'], $submission['category']);
        $stmt->execute();
        $publishedId = $stmt->insert_id;
        $stmt->close();

        $stmt = $connect->prepare("UPDATE blog_submissions SET status='approved', reviewed_at=NOW(), reviewer=?, published_post_id=? WHERE id=?");
        $reviewer = $_SESSION['blog_admin_user'] ?? 'Admin';
        $stmt->bind_param('sii', $reviewer, $publishedId, $submissionId);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: blog_edit.php');
    exit;
}

// --- Reject submitted blog ---
if (isset($_GET['reject_submission'])) {
    $submissionId = intval($_GET['reject_submission']);
    $stmt = $connect->prepare("UPDATE blog_submissions SET status='rejected', reviewed_at=NOW(), reviewer=? WHERE id=?");
    $reviewer = $_SESSION['blog_admin_user'] ?? 'Admin';
    $stmt->bind_param('si', $reviewer, $submissionId);
    $stmt->execute();
    $stmt->close();
    header('Location: blog_edit.php');
    exit;
}

// --- Fetch posts ---
$res = $connect->query("SELECT * FROM blog_posts ORDER BY created_at DESC");
$posts = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

// --- Fetch pending submissions ---
$submissionResult = $connect->query("SELECT * FROM blog_submissions ORDER BY submitted_at DESC");
$submissions = $submissionResult ? $submissionResult->fetch_all(MYSQLI_ASSOC) : [];
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta name="robots" content="noindex, nofollow">
    <meta charset="UTF-8">
    <title>Edit Blog Posts</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark" style="background:linear-gradient(90deg,#e31414,#89374a,#4f1322);">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold">Blog Admin Panel</span>
        <div class="d-flex">
            <span class="navbar-text me-3 text-white">Welcome, <?= htmlspecialchars(isset($_SESSION['blog_admin_user']) ? $_SESSION['blog_admin_user'] : 'Admin') ?></span>
            <a href="?logout=1" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header bg-white border-0">
                    <h4 class="mb-0">Create / Edit Blog Post</h4>
                </div>
                <div class="card-body">
                    <form method="post" enctype="multipart/form-data" id="blogForm">
                        <input type="hidden" name="id" id="postId">
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <input class="form-control" name="category" id="postCategory" placeholder="Category" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input class="form-control" name="title" id="postTitle" placeholder="Title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Content</label>
                            <textarea class="form-control" name="content" id="postContent" placeholder="Content" rows="7" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input class="form-control" type="file" name="image" accept="image/*">
                        </div>
                        <div class="d-flex justify-content-between">
                            <button class="btn btn-success px-4">Save Post</button>
                            <button type="button" class="btn btn-secondary px-4" onclick="resetForm()">Clear</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="card shadow">
                <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between">
                    <h4 class="mb-0">All Blog Posts</h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($posts as $p): ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($p['title']) ?></td>
                                    <td class="text-muted small"><?= $p['created_at'] ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary me-1" onclick="editPost(<?= $p['id'] ?>, '<?= htmlspecialchars(addslashes($p['title'])) ?>', `<?= htmlspecialchars(addslashes($p['content'])) ?>`, '<?= htmlspecialchars(addslashes($p['category'] ?? '')) ?>')"><i class="bi bi-pencil"></i> Edit</button>
                                        <a href="?delete=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this post?')"><i class="bi bi-trash"></i> Delete</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-10 mx-auto">
            <div class="card shadow">
                <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between">
                    <h4 class="mb-0">Pending Blog Submissions</h4>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Status</th>
                                    <th>Submitted</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($submissions as $s): ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($s['title']) ?></td>
                                    <td><?= htmlspecialchars($s['author_name'] ?: 'Guest') ?></td>
                                    <td><?= htmlspecialchars(ucfirst($s['status'])) ?></td>
                                    <td class="text-muted small"><?= $s['submitted_at'] ?></td>
                                    <td>
                                        <?php if ($s['status'] === 'pending'): ?>
                                            <a href="?approve_submission=<?= $s['id'] ?>" class="btn btn-sm btn-success me-1" onclick="return confirm('Approve this submission and publish it?')">Approve</a>
                                            <a href="?reject_submission=<?= $s['id'] ?>" class="btn btn-sm btn-warning" onclick="return confirm('Reject this submission?')">Reject</a>
                                        <?php else: ?>
                                            <span class="text-muted small">Reviewed</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script>
function editPost(id, title, content, category) {
    document.getElementById('postId').value = id;
    document.getElementById('postTitle').value = title;
    document.getElementById('postContent').value = content;
    document.getElementById('postCategory').value = category || '';
    window.scrollTo({top:0,behavior:'smooth'});
}
function resetForm() {
        document.getElementById('blogForm').reset();
        document.getElementById('postId').value = '';
}
</script>
</body>
</html>
