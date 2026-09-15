<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="robots" content="noindex, nofollow">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Request a Return | Iwalewa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>body{background:#f8f8f8;font-family:Commissioner,Arial,sans-serif}.form-card{max-width:760px;margin:40px auto;padding:24px;background:#fff;border-radius:8px;box-shadow:0 4px 18px rgba(0,0,0,.06)}</style>
</head>
<body>
<?php include 'components/header.php'; ?>
<div class="form-card">
  <h3>Return Request</h3>
  <p>Please complete this form to request a return. Our team will follow up with instructions.</p>
  <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
    <div class="alert alert-success">Your request has been received. We will contact you shortly.</div>
  <?php endif; ?>
  <form method="post" action="components/returns_submit.php">
    <div class="mb-3">
      <label class="form-label">Order number</label>
      <input name="order_id" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Your name</label>
      <input name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input name="email" type="email" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Reason for return</label>
      <textarea name="reason" class="form-control" rows="4" required></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Prefered outcome</label>
      <select name="outcome" class="form-select">
        <option value="refund">Refund</option>
        <option value="exchange">Exchange</option>
        <option value="store_credit">Store credit</option>
      </select>
    </div>
    <button class="btn btn-primary" type="submit">Submit request</button>
  </form>
</div>
<?php include 'components/footer.php'; ?>
</body>
</html>
