<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/affiliate_dashboard_error.log');

session_start();

$affiliate_email = $_GET['email'] ?? ($_SESSION['affiliate_email'] ?? '');
$affiliate_code = $_GET['code'] ?? ($_SESSION['affiliate_code'] ?? '');

require_once __DIR__ . '/db/connection.php';

if (!$connect) {
    error_log('Database connection failed');
    http_response_code(500);
    die('Database connection error. Please try again later.');
}

if (!$affiliate_email) {
    die("Access denied. Please use your unique dashboard link from the affiliate programme.");
}

$email_check = $connect->prepare("SELECT id, name, email, code, status, commission_rate FROM affiliates WHERE email = ? LIMIT 1");
if (!$email_check) {
    error_log('Email check prepare failed: ' . $connect->error);
    http_response_code(500);
    die('Database error.');
}

$email_check->bind_param('s', $affiliate_email);
if (!$email_check->execute()) {
    error_log('Email check execute failed: ' . $email_check->error);
    http_response_code(500);
    die('Database error.');
}

$email_result = $email_check->get_result();
if ($email_result->num_rows === 0) {
    die("Affiliate account not found. Please apply for the affiliate programme first.");
}

$affiliate = $email_result->fetch_assoc();
$email_check->close();

if ($affiliate_code && $affiliate_code !== $affiliate['code']) {
    die("Invalid access code.");
}

if ($affiliate['status'] === 'pending' && !$affiliate_code) {
    die("Your affiliate application is still pending approval.");
}

$_SESSION['affiliate_email'] = $affiliate['email'];
$_SESSION['affiliate_code'] = $affiliate['code'];

$affiliate_id = $affiliate['id'];

$sales_stmt = $connect->prepare("SELECT COUNT(*) as total_orders, SUM(price) as total_sales FROM orders WHERE affiliate_id = ?");
$sales_stmt->bind_param('i', $affiliate_id);
$sales_stmt->execute();
$sales_result = $sales_stmt->get_result()->fetch_assoc();
$sales_stmt->close();

$commission_stmt = $connect->prepare("SELECT SUM(CASE WHEN status='pending' THEN commission_amount ELSE 0 END) as pending_commission, SUM(CASE WHEN status='approved' THEN commission_amount ELSE 0 END) as approved_commission, SUM(CASE WHEN status='paid' THEN commission_amount ELSE 0 END) as paid_commission FROM commissions WHERE affiliate_id = ?");
$commission_stmt->bind_param('i', $affiliate_id);
$commission_stmt->execute();
$commission_stats = $commission_stmt->get_result()->fetch_assoc();
$commission_stmt->close();

$orders = [];
$orders_stmt = $connect->prepare("SELECT o.id, o.product_title, o.price, o.status, c.commission_amount, c.status as commission_status, o.created_at FROM orders o LEFT JOIN commissions c ON o.id = c.order_id WHERE o.affiliate_id = ? ORDER BY o.created_at DESC LIMIT 20");
$orders_stmt->bind_param('i', $affiliate_id);
$orders_stmt->execute();
$orders_result = $orders_stmt->get_result();
while ($row = $orders_result->fetch_assoc()) {
    $orders[] = $row;
}
$orders_stmt->close();
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($affiliate['name']); ?> - Affiliate Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background: #f8fafc; }
        .stat-card { background: white; border-radius: 8px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .stat-card h6 { color: #666; font-size: 0.9rem; margin-bottom: 0.5rem; text-transform: uppercase; }
        .stat-card .value { font-size: 1.8rem; font-weight: bold; color: #0d6efd; }
        .referral-code { 
            background: #f5f5f5; 
            border: 2px solid #0d6efd; 
            border-radius: 4px; 
            padding: 1rem; 
            text-align: center;
        }
        .referral-code .code { font-size: 1.5rem; font-weight: bold; font-family: monospace; }
        .referral-url { font-size: 0.9rem; color: #666; margin-top: 0.5rem; word-break: break-all; }
        .copy-btn { cursor: pointer; }
        table { font-size: 0.95rem; }
    </style>
</head>
<body>
<nav class="navbar bg-white border-bottom">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h5">
            <img src="https://iwalewagallery.com/pics/iwalewa_gallery_of_arts.png" alt="Iwalewa" height="40" class="me-2"> 
            Affiliate Dashboard
        </span>
    </div>
</nav>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3">Welcome, <?php echo htmlspecialchars($affiliate['name']); ?>!</h1>
            <p class="text-muted">
                Status: <span class="badge 
                    <?php echo $affiliate['status'] === 'approved' ? 'bg-success' : 'bg-warning'; ?>
                ">
                    <?php echo ucfirst($affiliate['status']); ?>
                </span>
            </p>
        </div>
    </div>

    <!-- Affiliate Code Section -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="referral-code">
                <h6 class="text-muted mb-3">Your Affiliate Code</h6>
                <div class="code"><?php echo htmlspecialchars($affiliate['code']); ?></div>
                <div class="referral-url">
                    <strong>Share this link:</strong><br>
                    <code id="referral-url">https://iwalewagallery.com/artworks?ref=<?php echo htmlspecialchars($affiliate['code']); ?></code>
                </div>
                <button class="btn btn-sm btn-primary mt-3 copy-btn" onclick="copyToClipboard('referral-url')">
                    <i class="bi bi-clipboard"></i> Copy Link
                </button>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="alert alert-info">
                <h6 class="alert-heading">Commission Info</h6>
                <p class="mb-0">You earn <strong><?php echo $affiliate['commission_rate']; ?>%</strong> commission on every sale made through your link.</p>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <h6>Total Orders</h6>
                <div class="value"><?php echo $sales_result['total_orders'] ?? 0; ?></div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <h6>Total Sales</h6>
                <div class="value">$<?php echo number_format($sales_result['total_sales'] ?? 0, 2); ?></div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <h6>Pending Commission</h6>
                <div class="value">$<?php echo number_format($commission_stats['pending_commission'] ?? 0, 2); ?></div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <h6>Paid Commission</h6>
                <div class="value text-success">$<?php echo number_format($commission_stats['paid_commission'] ?? 0, 2); ?></div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Recent Orders</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Sale Price</th>
                                    <th>Your Commission</th>
                                    <th>Order Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($orders)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No orders yet. Start sharing your link!</td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($order['product_title']); ?></td>
                                        <td>$<?php echo number_format($order['price'], 2); ?></td>
                                        <td>
                                            <strong>$<?php echo number_format($order['commission_amount'] ?? 0, 2); ?></strong>
                                            <br>
                                            <small class="text-muted">
                                                <?php echo ucfirst($order['commission_status'] ?? 'pending'); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <span class="badge 
                                                <?php echo $order['status'] === 'success' ? 'bg-success' : 'bg-warning text-dark'; ?>
                                            ">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(elementId) {
    const text = document.getElementById(elementId).textContent;
    navigator.clipboard.writeText(text).then(() => {
        alert('Copied to clipboard!');
    });
}
</script>

</body>
</html>
