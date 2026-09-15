<?php
session_start();
require_once __DIR__ . '/../db/connection.php';

// Check if user is admin (match existing admin session check)
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: logina');
    exit;
}

$affiliate_id = $_GET['id'] ?? 0;

// Get affiliate info
$stmt = $connect->prepare("SELECT id, name, email, phone, code, status, commission_rate, created_at FROM affiliates WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $affiliate_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    header('Location: /admin/affiliates.php');
    exit;
}
$affiliate = $result->fetch_assoc();
$stmt->close();

// Get commission stats
$stats_stmt = $connect->prepare("
    SELECT 
        COUNT(*) as total_orders,
        SUM(sales_amount) as total_sales,
        SUM(CASE WHEN status='pending' THEN commission_amount ELSE 0 END) as pending_commission,
        SUM(CASE WHEN status='approved' THEN commission_amount ELSE 0 END) as approved_commission,
        SUM(CASE WHEN status='paid' THEN commission_amount ELSE 0 END) as paid_commission
    FROM commissions WHERE affiliate_id = ?
");
$stats_stmt->bind_param('i', $affiliate_id);
$stats_stmt->execute();
$stats = $stats_stmt->get_result()->fetch_assoc();
$stats_stmt->close();

// Get commission details
$commissions = [];
$comm_stmt = $connect->prepare("
    SELECT 
        c.id, c.order_id, c.sales_amount, c.commission_rate, 
        c.commission_amount, c.status, c.paid_date, c.created_at,
        o.product_title, o.email as buyer_email
    FROM commissions c
    JOIN orders o ON c.order_id = o.id
    WHERE c.affiliate_id = ?
    ORDER BY c.created_at DESC
");
$comm_stmt->bind_param('i', $affiliate_id);
$comm_stmt->execute();
$comm_result = $comm_stmt->get_result();
while ($row = $comm_result->fetch_assoc()) {
    $commissions[] = $row;
}
$comm_stmt->close();

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Affiliate: <?= htmlspecialchars($affiliate['name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background: #f8fafc; }
        .stat-card { background: white; border-radius: 8px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .stat-card h6 { color: #666; font-size: 0.9rem; margin-bottom: 0.5rem; text-transform: uppercase; }
        .stat-card .value { font-size: 1.8rem; font-weight: bold; color: #0d6efd; }
    </style>
</head>
<body>
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <a href="/admin/affiliates.php" class="btn btn-sm btn-outline-secondary mb-3">
                <i class="bi bi-arrow-left"></i> Back to Affiliates
            </a>
            <h1 class="h3"><?= htmlspecialchars($affiliate['name']) ?></h1>
            <p class="text-muted">
                <strong>Email:</strong> <?= htmlspecialchars($affiliate['email']) ?><br>
                <strong>Code:</strong> <code><?= htmlspecialchars($affiliate['code']) ?></code><br>
                <strong>Status:</strong> <span class="badge <?= $affiliate['status'] === 'approved' ? 'bg-success' : 'bg-warning text-dark' ?>">
                    <?= ucfirst($affiliate['status']) ?>
                </span>
            </p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <h6>Total Orders</h6>
                <div class="value"><?= $stats['total_orders'] ?? 0 ?></div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <h6>Total Sales</h6>
                <div class="value">$<?= number_format($stats['total_sales'] ?? 0, 2) ?></div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <h6>Pending Commission</h6>
                <div class="value">$<?= number_format($stats['pending_commission'] ?? 0, 2) ?></div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <h6>Paid Commission</h6>
                <div class="value text-success">$<?= number_format($stats['paid_commission'] ?? 0, 2) ?></div>
            </div>
        </div>
    </div>

    <!-- Commission Details -->
    <div class="card">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Commission Details</h5>
            <?php if ($stats['pending_commission'] > 0): ?>
            <button class="btn btn-sm btn-success" onclick="approveAllPending(<?= $affiliate_id ?>)">
                <i class="bi bi-check-circle"></i> Approve All Pending
            </button>
            <?php endif; ?>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Product</th>
                            <th>Sales Amount</th>
                            <th>Commission Rate</th>
                            <th>Commission Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($commissions)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No commissions yet</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($commissions as $comm): ?>
                            <tr>
                                <td><small>#<?= $comm['order_id'] ?></small></td>
                                <td><?= htmlspecialchars($comm['product_title']) ?></td>
                                <td>$<?= number_format($comm['sales_amount'], 2) ?></td>
                                <td><?= $comm['commission_rate'] ?>%</td>
                                <td><strong>$<?= number_format($comm['commission_amount'], 2) ?></strong></td>
                                <td>
                                    <span class="badge 
                                        <?php 
                                            if ($comm['status'] === 'pending') echo 'bg-warning text-dark';
                                            elseif ($comm['status'] === 'approved') echo 'bg-info';
                                            elseif ($comm['status'] === 'paid') echo 'bg-success';
                                        ?>
                                    ">
                                        <?= ucfirst($comm['status']) ?>
                                    </span>
                                </td>
                                <td><small><?= date('M d, Y', strtotime($comm['created_at'])) ?></small></td>
                                <td>
                                    <?php if ($comm['status'] === 'pending'): ?>
                                    <button class="btn btn-xs btn-sm btn-info" onclick="approveCommission(<?= $comm['id'] ?>)">
                                        Approve
                                    </button>
                                    <?php elseif ($comm['status'] === 'approved'): ?>
                                    <button class="btn btn-xs btn-sm btn-success" onclick="markPaid(<?= $comm['id'] ?>)">
                                        Mark Paid
                                    </button>
                                    <?php else: ?>
                                    <span class="text-success"><i class="bi bi-check-circle-fill"></i> Paid</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function approveCommission(id) {
    if (!confirm('Approve this commission?')) return;
    fetch('/trans/commission_action.php', {
        method: 'POST',
        body: new URLSearchParams({
            action: 'approve',
            commission_id: id
        })
    }).then(r => r.json()).then(data => {
        if (data.success) {
            alert('Commission approved');
            location.reload();
        } else {
            alert('Error: ' + (data.error || 'Unknown error'));
        }
    });
}

function markPaid(id) {
    if (!confirm('Mark this commission as paid?')) return;
    fetch('/trans/commission_action.php', {
        method: 'POST',
        body: new URLSearchParams({
            action: 'mark_paid',
            commission_id: id
        })
    }).then(r => r.json()).then(data => {
        if (data.success) {
            alert('Commission marked as paid');
            location.reload();
        } else {
            alert('Error: ' + (data.error || 'Unknown error'));
        }
    });
}

function approveAllPending(affiliateId) {
    if (!confirm('Approve all pending commissions for this affiliate?')) return;
    fetch('/trans/commission_action.php', {
        method: 'POST',
        body: new URLSearchParams({
            action: 'approve_all_pending',
            affiliate_id: affiliateId
        })
    }).then(r => r.json()).then(data => {
        if (data.success) {
            alert('All pending commissions approved');
            location.reload();
        } else {
            alert('Error: ' + (data.error || 'Unknown error'));
        }
    });
}
</script>

</body>
</html>
