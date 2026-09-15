<?php
session_start();
require_once __DIR__ . '/../db/connection.php';

// Check if user is admin (match existing admin session check)
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: logina');
    exit;
}

// Get commission summary by status
$summary_stmt = $connect->prepare("
    SELECT 
        status,
        COUNT(*) as count,
        SUM(commission_amount) as total
    FROM commissions
    GROUP BY status
");
$summary_stmt->execute();
$summary_result = $summary_stmt->get_result();
$summary = [];
while ($row = $summary_result->fetch_assoc()) {
    $summary[$row['status']] = $row;
}
$summary_stmt->close();

// Get approved commissions waiting to be paid
$pending_payout = [];
$pending_stmt = $connect->prepare("
    SELECT 
        c.id, c.commission_amount, c.created_at,
        a.id as affiliate_id, a.name, a.email, a.code,
        o.product_title, o.id as order_id
    FROM commissions c
    JOIN affiliates a ON c.affiliate_id = a.id
    JOIN orders o ON c.order_id = o.id
    WHERE c.status = 'approved'
    ORDER BY c.created_at ASC
");
$pending_stmt->execute();
$pending_result = $pending_stmt->get_result();
while ($row = $pending_result->fetch_assoc()) {
    $pending_payout[] = $row;
}
$pending_stmt->close();

// Group by affiliate for bulk payout
$payout_by_affiliate = [];
foreach ($pending_payout as $payout) {
    $aff_id = $payout['affiliate_id'];
    if (!isset($payout_by_affiliate[$aff_id])) {
        $payout_by_affiliate[$aff_id] = [
            'affiliate_id' => $aff_id,
            'name' => $payout['name'],
            'email' => $payout['email'],
            'code' => $payout['code'],
            'total_amount' => 0,
            'commission_count' => 0,
            'commissions' => []
        ];
    }
    $payout_by_affiliate[$aff_id]['total_amount'] += $payout['commission_amount'];
    $payout_by_affiliate[$aff_id]['commission_count']++;
    $payout_by_affiliate[$aff_id]['commissions'][] = $payout;
}

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payout Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background: #f8fafc; }
        .stat-card { background: white; border-radius: 8px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .stat-card h6 { color: #666; font-size: 0.9rem; margin-bottom: 0.5rem; text-transform: uppercase; }
        .stat-card .value { font-size: 1.8rem; font-weight: bold; color: #0d6efd; }
        .payout-card { border-left: 4px solid #0d6efd; }
    </style>
</head>
<body>
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3"><i class="bi bi-cash-coin"></i> Payout Management</h1>
            <p class="text-muted">Manage affiliate commissions and payouts</p>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <h6>Pending Commission</h6>
                <div class="value">$<?= number_format($summary['pending']['total'] ?? 0, 2) ?></div>
                <small class="text-muted"><?= $summary['pending']['count'] ?? 0 ?> commissions</small>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <h6>Approved (Ready to Pay)</h6>
                <div class="value text-warning">$<?= number_format($summary['approved']['total'] ?? 0, 2) ?></div>
                <small class="text-muted"><?= $summary['approved']['count'] ?? 0 ?> commissions</small>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <h6>Paid Out</h6>
                <div class="value text-success">$<?= number_format($summary['paid']['total'] ?? 0, 2) ?></div>
                <small class="text-muted"><?= $summary['paid']['count'] ?? 0 ?> commissions</small>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <h6>Total Owed</h6>
                <div class="value text-danger">$<?= number_format(($summary['pending']['total'] ?? 0) + ($summary['approved']['total'] ?? 0), 2) ?></div>
                <small class="text-muted">Excluding paid</small>
            </div>
        </div>
    </div>

    <!-- Pending Payouts by Affiliate -->
    <div class="card">
        <div class="card-header bg-light">
            <h5 class="mb-0">
                <i class="bi bi-clock-history"></i> Ready for Payout
                <span class="badge bg-warning ms-2"><?= count($payout_by_affiliate) ?> affiliates</span>
            </h5>
        </div>
        <div class="card-body">
            <?php if (empty($payout_by_affiliate)): ?>
            <p class="text-muted text-center py-4">No commissions ready for payout</p>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($payout_by_affiliate as $aff_key => $affiliate_payout): ?>
                    <div class="col-md-6 mb-3">
                        <div class="card payout-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6 class="card-title mb-1"><?= htmlspecialchars($affiliate_payout['name']) ?></h6>
                                        <small class="text-muted">
                                            <?= htmlspecialchars($affiliate_payout['email']) ?><br>
                                            Code: <code><?= htmlspecialchars($affiliate_payout['code']) ?></code>
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <div class="h4 mb-0 text-success">$<?= number_format($affiliate_payout['total_amount'], 2) ?></div>
                                        <small class="text-muted"><?= $affiliate_payout['commission_count'] ?> commission<?= $affiliate_payout['commission_count'] > 1 ? 's' : '' ?></small>
                                    </div>
                                </div>
                                
                                <!-- Commission list -->
                                <div class="small mb-3">
                                    <div class="mb-2" style="max-height: 150px; overflow-y: auto;">
                                        <?php foreach ($affiliate_payout['commissions'] as $comm): ?>
                                        <div class="d-flex justify-content-between text-muted" style="font-size: 0.85rem;">
                                            <span><?= htmlspecialchars($comm['product_title']) ?></span>
                                            <span>$<?= number_format($comm['commission_amount'], 2) ?></span>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                
                                <button class="btn btn-sm btn-success w-100" onclick="processAffiliatePayout(<?= $affiliate_payout['affiliate_id'] ?>, '<?= addslashes($affiliate_payout['name']) ?>')">
                                    <i class="bi bi-check-circle"></i> Mark as Paid
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Action: Bulk Mark All as Paid -->
    <?php if (!empty($payout_by_affiliate)): ?>
    <div class="mt-4">
        <button class="btn btn-lg btn-success" onclick="bulkPayAll()">
            <i class="bi bi-check-double"></i> Mark All ({count} affiliates) as Paid
        </button>
    </div>
    <?php endif; ?>
</div>

<script>
function processAffiliatePayout(affiliateId, name) {
    if (!confirm(`Process payout for ${name}? All approved commissions will be marked as paid.`)) return;
    
    fetch('/trans/payout_action.php', {
        method: 'POST',
        body: new URLSearchParams({
            action: 'pay_affiliate',
            affiliate_id: affiliateId
        })
    }).then(r => r.json()).then(data => {
        if (data.success) {
            alert(`Payout processed for ${name}!`);
            location.reload();
        } else {
            alert('Error: ' + (data.error || 'Unknown error'));
        }
    }).catch(err => alert('Error: ' + err));
}

function bulkPayAll() {
    if (!confirm('Mark ALL awaiting payouts as paid? This cannot be undone.')) return;
    
    fetch('/trans/payout_action.php', {
        method: 'POST',
        body: new URLSearchParams({
            action: 'pay_all'
        })
    }).then(r => r.json()).then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Error: ' + (data.error || 'Unknown error'));
        }
    }).catch(err => alert('Error: ' + err));
}
</script>

</body>
</html>
