<?php
session_start();
require_once('../db/connection.php');
require_once('../db/blog_migrations.php');
ensure_blog_tables($connect);

// Check if admin is logged in (allow Newsletter role)
if (empty($_SESSION['admin_logged_in'])) {
  header('Location: logina.php');
  exit;
}
$adminRole = strtolower($_SESSION['admin_role'] ?? '');
if (!in_array($adminRole, ['admin', 'newsletter'])) {
  header('Location: logina.php');
  exit;
}

$adminId = $_SESSION['admin_id'] ?? null;
$adminEmail = $_SESSION['admin_email'] ?? 'Unknown';
$action = $_GET['action'] ?? 'list';
$submissionId = $_GET['id'] ?? null;
$errors = [];
$success = false;

function get_submission_image_url(?string $imagePath): string {
    if (empty($imagePath)) {
        return '';
    }
    if (preg_match('#^(https?:)?//#i', $imagePath) || str_starts_with($imagePath, '/')) {
        return $imagePath;
    }
    return '../uploads/' . ltrim($imagePath, '/');
}

// Handle approval
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'approve') {
    $submissionId = intval($_POST['submission_id'] ?? 0);
    $reviewNotes = trim($_POST['review_notes'] ?? '');
    
    if ($submissionId > 0) {
        // Get the submission details
        $stmt = $connect->prepare("SELECT * FROM blog_submissions WHERE id = ?");
        $stmt->bind_param('i', $submissionId);
        $stmt->execute();
        $result = $stmt->get_result();
        $submission = $result->fetch_assoc();
        $stmt->close();
        
        if ($submission && $submission['status'] === 'pending') {
            // Create published blog post
            $stmt = $connect->prepare("INSERT INTO blog_posts (title, slug, content, image, author, category, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'published', NOW())");
            $stmt->bind_param('ssssss', $submission['title'], $submission['slug'], $submission['content'], $submission['image'], $submission['author_name'], $submission['category']);
            
            if ($stmt->execute()) {
                $publishedPostId = $stmt->insert_id;
                $stmt->close();
                
                // Update submission as approved
                $stmt = $connect->prepare("UPDATE blog_submissions SET status = 'approved', review_notes = ?, reviewer = ?, reviewed_at = NOW(), published_post_id = ? WHERE id = ?");
                $stmt->bind_param('ssii', $reviewNotes, $adminEmail, $publishedPostId, $submissionId);
                $stmt->execute();
                $stmt->close();
                
                $success = true;
                $action = 'list';

                // Send approval email to submitter if email present
                if (!empty($submission['author_email']) && file_exists(__DIR__ . '/mailer.php')) {
                    require_once __DIR__ . '/mailer.php';
                    $to = $submission['author_email'];
                    $subject = "Your blog submission has been approved";
                    $body = "Hello " . ($submission['full_name'] ?? '') . ",\n\n" .
                        "Your submission titled '" . $submission['title'] . "' has been approved and published.\n\n" .
                        "You can view it here: " . (isset($_SERVER['REQUEST_SCHEME']) ? $_SERVER['REQUEST_SCHEME'] : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . 
                        "/blog.php?slug=" . urlencode($submission['slug']) . "\n\n" .
                        "Review notes: " . ($reviewNotes ?: 'None') . "\n\n" .
                        "Regards,\nIwalewa Gallery";
                    send_admin_mail($to, $subject, $body);
                }
            } else {
                $errors[] = 'Failed to create blog post.';
            }
        } else {
            $errors[] = 'Submission not found or already processed.';
        }
    }
}

// Handle rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'reject') {
    $submissionId = intval($_POST['submission_id'] ?? 0);
    $reviewNotes = trim($_POST['review_notes'] ?? '');
    
    if ($submissionId > 0) {
        $stmt = $connect->prepare("UPDATE blog_submissions SET status = 'rejected', review_notes = ?, reviewer = ?, reviewed_at = NOW() WHERE id = ?");
        $stmt->bind_param('ssi', $reviewNotes, $adminEmail, $submissionId);
        
        if ($stmt->execute()) {
            $success = true;
            $action = 'list';
        } else {
            $errors[] = 'Failed to reject submission.';
        }
        $stmt->close();
    }

      // Send rejection email to submitter if present
      if ($success && !empty($submissionId)) {
          $sstmt = $connect->prepare("SELECT * FROM blog_submissions WHERE id = ?");
          $sstmt->bind_param('i', $submissionId);
          $sstmt->execute();
          $sres = $sstmt->get_result();
          $srow = $sres->fetch_assoc();
          $sstmt->close();
          $adminMailerPath = __DIR__ . '/mailer.php';
          $vendorAutoload = __DIR__ . '/../vendor/autoload.php';
          if (!empty($srow['author_email']) && file_exists($adminMailerPath) && file_exists($vendorAutoload)) {
              require_once $adminMailerPath;
              $to = $srow['author_email'];
              $subject = "Your blog submission has been rejected";
              $body = "Hello " . ($srow['full_name'] ?? '') . ",\n\n" .
                      "We're sorry to inform you that your submission titled '" . $srow['title'] . "' has been rejected.\n\n" .
                      "Review notes: " . ($reviewNotes ?: 'None') . "\n\n" .
                      "If you wish to resubmit after edits, please do so via the submission form.\n\nRegards,\nIwalewa Gallery";
              send_admin_mail($to, $subject, $body);
          }
      }
}

// Get list of pending submissions
$pendingSubmissions = [];
if ($action === 'list') {
    $result = $connect->query("SELECT * FROM blog_submissions WHERE status = 'pending' ORDER BY submitted_at DESC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $pendingSubmissions[] = $row;
        }
    }
}

// Get single submission details
$submission = null;
if ($action === 'view' && $submissionId) {
    $stmt = $connect->prepare("SELECT * FROM blog_submissions WHERE id = ?");
    $stmt->bind_param('i', $submissionId);
    $stmt->execute();
    $result = $stmt->get_result();
    $submission = $result->fetch_assoc();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog Submissions Review</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body { font-family: 'Commissioner', sans-serif; background: #f4f6f8; }
    .page-header { margin-bottom: 1.5rem; }
    .submission-card { border: 1px solid #dee2e6; border-radius: 1rem; box-shadow: 0 0.5rem 1.25rem rgba(18, 38, 63, 0.05); }
    .submission-badge { font-size: 0.8rem; }
    .review-box { background-color: #ffffff; border: 1px solid #e9ecef; border-radius: 1rem; padding: 1.5rem; }
    .review-label { font-weight: 600; color: #495057; }
    .detail-chip { background: #f8f9fa; border-radius: 0.85rem; padding: 0.4rem 0.75rem; margin-right: 0.4rem; display: inline-block; }
  </style>
</head>
<body>
  <?php include 'header.php'; ?>
  <div class="container-fluid p-4">
    <div class="page-header">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
        <div>
          <h1 class="mb-1">Blog Submissions Review</h1>
          <p class="text-muted mb-0">Review drafts from artists, then approve or reject them with notes.</p>
        </div>
        <a href="dashboarda.php" class="btn btn-outline-secondary align-self-center">Back to Dashboard</a>
      </div>
    </div>

    <?php if ($success): ?>
      <div class="alert alert-success">Action completed successfully.</div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error) { echo '<li>' . htmlspecialchars($error) . '</li>'; } ?></ul></div>
    <?php endif; ?>

    <?php if ($action === 'list'): ?>
      <div class="mb-4">
        <h3 class="mb-0">Pending Submissions <small class="text-muted">(<?= count($pendingSubmissions) ?>)</small></h3>
      </div>

      <?php if (empty($pendingSubmissions)): ?>
        <div class="alert alert-info">No pending submissions at this time.</div>
      <?php else: ?>
        <div class="row gy-4">
          <?php foreach ($pendingSubmissions as $sub): ?>
            <div class="col-xl-6 col-lg-6 col-md-12">
              <div class="card submission-card h-100 overflow-hidden">
                <div class="card-body d-flex flex-column">
                  <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-start gap-3">
                      <div>
                        <h5 class="card-title mb-1"><?= htmlspecialchars($sub['title']) ?></h5>
                        <div class="text-muted">by <?= htmlspecialchars($sub['full_name'] ?: $sub['author_name']) ?></div>
                      </div>
                      <span class="badge bg-danger submission-badge">Pending</span>
                    </div>
                  </div>

                  <div class="mb-3">
                    <span class="detail-chip"><?= htmlspecialchars($sub['category']) ?></span>
                    <span class="detail-chip"><?= date('M d, Y', strtotime($sub['submitted_at'])) ?></span>
                  </div>

                  <p class="text-muted mb-3"><?= htmlspecialchars(substr($sub['content'], 0, 170)) ?>...</p>

                  <?php if ($sub['image']): ?>
                    <div class="mb-3">
                      <img src="<?= htmlspecialchars(get_submission_image_url($sub['image'])) ?>" alt="Submission image" class="img-fluid rounded" style="max-height: 180px; width: 100%; object-fit: cover;">
                    </div>
                  <?php endif; ?>

                  <div class="mt-auto pt-3 border-top">
                    <div class="small text-muted mb-2">Email: <?= htmlspecialchars($sub['author_email']) ?></div>
                    <a href="?action=view&id=<?= $sub['id'] ?>" class="btn btn-sm w-100">Review submission</a>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    <?php elseif ($action === 'view' && $submission): ?>
      <div class="mb-3">
        <a href="?action=list" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Back to List</a>
      </div>

      <div class="row gx-4 gy-4">
        <div class="col-xl-7">
          <div class="card review-box">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start mb-4 gap-3">
                <div>
                  <h3 class="mb-1"><?= htmlspecialchars($submission['title']) ?></h3>
                  <div class="text-muted">Submitted <?= date('M d, Y H:i', strtotime($submission['submitted_at'])) ?></div>
                </div>
                <span class="badge bg-warning text-dark">Pending review</span>
              </div>

              <div class="row g-3 mb-4">
                <div class="col-sm-6">
                  <div class="review-label">Full Name</div>
                  <div class="text-dark"><?= htmlspecialchars($submission['full_name']) ?></div>
                </div>
                <div class="col-sm-6">
                  <div class="review-label">Pen Name</div>
                  <div class="text-dark"><?= htmlspecialchars($submission['author_name']) ?></div>
                </div>
                <div class="col-sm-6">
                  <div class="review-label">Email</div>
                  <div class="text-dark"><?= htmlspecialchars($submission['author_email']) ?></div>
                </div>
                <div class="col-sm-6">
                  <div class="review-label">Category</div>
                  <div class="text-dark"><?= htmlspecialchars($submission['category']) ?></div>
                </div>
              </div>

              <?php if ($submission['image']): ?>
                <div class="mb-4">
                  <img src="<?= htmlspecialchars(get_submission_image_url($submission['image'])) ?>" alt="Submission image" class="img-fluid rounded" style="max-height: 420px; object-fit: cover; width:100%;">
                </div>
              <?php endif; ?>

              <div>
                <div class="review-label mb-2">Content</div>
                <div class="bg-light p-4 rounded">
                  <?= nl2br(htmlspecialchars($submission['content'])) ?>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-5">
          <div class="card review-box h-100">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title mb-3">Review decision</h5>
              <p class="text-muted">Add notes and choose approval or rejection. A notification email will be sent to the submitter.</p>

              <form method="POST" class="mt-4 flex-grow-1 d-flex flex-column">
                <input type="hidden" name="submission_id" value="<?= $submission['id'] ?>">

                <div class="mb-4">
                  <label class="form-label">Review Notes</label>
                  <textarea name="review_notes" class="form-control" rows="6" placeholder="Add feedback or notes..."></textarea>
                </div>

                <div class="d-grid gap-3 mt-auto">
                  <button type="submit" formaction="?action=approve" class="btn btn-success btn-lg">
                    <i class="fas fa-check me-2"></i>Approve & Publish
                  </button>
                  <button type="submit" formaction="?action=reject" class="btn btn-outline-danger btn-lg">
                    <i class="fas fa-times me-2"></i>Reject
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>

  </div>

  <?php include 'footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
