<?php
// thank-you.php - Purchase confirmation page with auto-redirect to user dashboard
require_once __DIR__ . '/login-user/session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thank You for Your Purchase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f7fafc;
            color: #2c3e50;
        }
        .thank-you-card {
            max-width: 720px;
            margin: 72px auto;
            border: none;
            border-radius: 20px;
            box-shadow: 0 28px 60px rgba(34, 47, 62, 0.08);
        }
        .thank-you-icon {
            width: 72px;
            height: 72px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #e9f7ef;
            color: #1f7a3a;
            font-size: 32px;
        }
        .redirect-note {
            color: #495057;
        }
    </style>
    <script>
        window.addEventListener('DOMContentLoaded', function () {
            setTimeout(function () {
                window.location.href = '/iwalewa/dashboard';
            }, 3200);
        });
    </script>
</head>
<body>
    <?php include __DIR__ . '/components/header.php'; ?>
    <div class="container">
        <div class="card thank-you-card p-5 text-center">
            <div class="thank-you-icon mb-4">
                <i class="bi bi-check-lg"></i>
            </div>
            <h1 class="display-6 mb-3">Thank you for your purchase!</h1>
            <p class="lead mb-4">We’ve received your order and are processing it now. You will be redirected to your recent orders shortly.</p>
            <?php if (!empty($_GET['payment_method']) || !empty($_GET['payment_id'])): ?>
                <div class="mb-4 text-start mx-auto" style="max-width: 420px;">
                    <?php if (!empty($_GET['payment_method'])): ?>
                        <p class="mb-2"><strong>Payment method:</strong> <?php echo htmlspecialchars($_GET['payment_method']); ?></p>
                    <?php endif; ?>
                    <?php if (!empty($_GET['payment_id'])): ?>
                        <p class="mb-0"><strong>Payment reference:</strong> <?php echo htmlspecialchars($_GET['payment_id']); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="redirect-note mb-4">If you are not redirected automatically, click the button below.</div>
            <a href="/iwalewa/dashboard" class="btn btn-primary btn-lg">Go to My Orders</a>
        </div>
    </div>
    <?php include __DIR__ . '/components/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
