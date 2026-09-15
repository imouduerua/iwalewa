<?php
$success = $_GET['status'] ?? '';
$error = isset($_GET['error']) ? htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') : '';
$msg = isset($_GET['msg']) ? htmlspecialchars($_GET['msg'], ENT_QUOTES, 'UTF-8') : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'components/head.php';?>
  <link rel="icon" href="https://iwalewagallery.com/pics/iwalewa_gallery_of_arts.png" type="image/png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="components/mystyles.css">
  <style>
    .affiliate-hero { background: #fff7db; border-left: 4px solid #ffc107; padding: 24px; margin-bottom: 24px; }
    .affiliate-card { border: 1px solid #e9ecef; border-radius: 12px; }
    .affiliate-card .card-body { padding: 2rem; }
    .badge-status { font-size: 0.8rem; }
  </style>
</head>
<body class="container-fluid" style="font-family: 'Commissioner';">
  <header>
    <?php include 'components/header.php';?>
    <?php include 'components/offcanvas_sm.php';?>
  </header>

  <main class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="affiliate-hero mb-4">
          <h2 class="mb-3">Join the Iwalewa Affiliate Programme</h2>
          <p class="mb-2">Share our artworks with your network and earn a commission on every confirmed sale that comes through your referral link.</p>
          <p class="mb-0">Approved affiliates receive a unique referral code they can use with product or collection links across WhatsApp, social media, email, and more.</p>
        </div>

        <?php if ($success === 'email_sent'): ?>
          <div class="alert alert-info"><i class="bi bi-info-circle"></i> <strong>Check your email!</strong> We've sent you a verification link. Please click it to confirm your application.</div>
        <?php elseif ($success === 'success'): ?>
          <div class="alert alert-success"><i class="bi bi-check-circle"></i> <?php echo $msg ?: 'Thank you! Your affiliate application has been submitted. We will review it and email you with next steps.'; ?></div>
        <?php elseif ($success === 'exists'): ?>
          <div class="alert alert-info">An application already exists for that email. We will be in touch shortly.</div>
        <?php elseif ($success === 'error'): ?>
          <div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> <?php echo $error ?: 'An unexpected error occurred. Please try again.'; ?></div>
        <?php endif; ?>

        <!-- Check application status -->
        <div class="card affiliate-card mb-4" style="border-left: 4px solid #0d6efd;">
          <div class="card-body">
            <h5 class="card-title mb-3"><i class="bi bi-speedometer2"></i> Already applied? Check your status and access your dashboard</h5>
            <form id="dashboard-form" class="row g-2">
              <div class="col-md-6">
                <input type="email" id="dashboard-email" class="form-control" placeholder="Your email" required>
              </div>
              <div class="col-md-6">
                <button type="button" class="btn btn-info w-100" onclick="accessDashboard()">
                  <i class="bi bi-door-open"></i> Access Dashboard
                </button>
              </div>
            </form>
          </div>
        </div>

        <div class="card affiliate-card mb-4">
          <div class="card-body">
            <h3 class="card-title">How it works</h3>
            <ul class="list-unstyled mt-3">
              <li class="mb-2"><strong>1.</strong> Apply with your name and email.</li>
              <li class="mb-2"><strong>2.</strong> We review and approve your application.</li>
              <li class="mb-2"><strong>3.</strong> Share referral links like <code>https://iwalewagallery.com/artworks?ref=YOURCODE</code>.</li>
              <li class="mb-0"><strong>4.</strong> Earn commission on each verified sale from your referral within our tracking window.</li>
            </ul>
          </div>
        </div>

        <div class="card affiliate-card">
          <div class="card-body">
            <h4 class="card-title mb-3">Apply for an affiliate account</h4>
            <form method="post" action="trans/affiliate_signup.php">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Full Name</label>
                  <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Email address</label>
                  <input type="email" name="email" class="form-control" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Phone number</label>
                  <input type="text" name="phone" class="form-control">
                </div>
                <div class="col-12">
                  <label class="form-label">How do you plan to promote Iwalewa artworks?</label>
                  <textarea name="notes" class="form-control" rows="4" required></textarea>
                </div>
                <div class="col-12 text-end">
                  <button type="submit" class="btn btn-primary">Submit application</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main>

  <?php include 'components/footer.php';?>

<script>
function accessDashboard() {
    const email = document.getElementById('dashboard-email').value.trim();
    if (!email) {
        alert('Please enter your email address');
        return;
    }
    
    // Fetch the affiliate's code
    fetch('/trans/get_affiliate_dashboard_link?email=' + encodeURIComponent(email))
        .then(r => r.json())
        .then(data => {
            if (data.success && data.code) {
                // Redirect to dashboard with email and code
                window.location.href = '/affiliate-dashboard?email=' + encodeURIComponent(email) + '&code=' + encodeURIComponent(data.code);
            } else {
                alert(data.error || 'No affiliate account found for this email.');
            }
        })
        .catch(err => alert('Error: ' + err));
}

// Allow Enter key to submit
document.getElementById('dashboard-email')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        accessDashboard();
    }
});
</script>

</body>
</html>
