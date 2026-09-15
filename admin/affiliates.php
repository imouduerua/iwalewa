<?php
session_start();
require_once __DIR__ . '/../db/connection.php';

// Check if user is admin (match existing admin session check)
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: logina');
    exit;
}

// Get all affiliates
$affiliates = [];
$_result = $connect->query("SHOW TABLES LIKE 'affiliates'");
$table_exists = $_result && $_result->num_rows > 0;

if (!$table_exists) {
    $setup_needed = true;
} else {
    $setup_needed = false;
    $_result = $connect->query("SELECT id, name, email, phone, code, status, commission_rate, created_at FROM affiliates ORDER BY created_at DESC");
    if ($_result) {
        while ($row = $_result->fetch_assoc()) {
            $affiliates[] = $row;
        }
    }
}

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Affiliates</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background: #f8fafc; }
        .status-badge { font-size: 0.85rem; padding: 0.35rem 0.65rem; }
        .action-btn { font-size: 0.85rem; padding: 0.35rem 0.7rem; }
        .affiliate-table { font-size: 0.95rem; }
        table thead { background: #0d6efd; color: white; }
        tr:hover { background: #f5f5f5; }
    </style>
</head>
<body>
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3"><i class="bi bi-people-fill"></i> Affiliate Management</h1>
            <p class="text-muted small">Approve, reject, and manage affiliate programme participants</p>
        </div>
    </div>

    <!-- Setup Message -->
    <?php if ($setup_needed): ?>
    <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
        <h4 class="alert-heading"><i class="bi bi-exclamation-triangle"></i> Setup Required</h4>
        <p>The affiliate programme tables have not been created yet. Click the button below to set them up.</p>
        <a href="setup_affiliates" class="btn btn-warning">
            <i class="bi bi-wrench"></i> Run Setup
        </a>
    </div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title small text-muted">Total Affiliates</h5>
                    <p class="card-text h4"><?= count($affiliates) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title small text-muted">Pending Approval</h5>
                    <p class="card-text h4"><?= count(array_filter($affiliates, fn($a) => $a['status'] === 'pending')) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title small text-muted">Approved</h5>
                    <p class="card-text h4"><?= count(array_filter($affiliates, fn($a) => $a['status'] === 'approved')) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title small text-muted">Rejected</h5>
                    <p class="card-text h4"><?= count(array_filter($affiliates, fn($a) => $a['status'] === 'rejected')) ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Affiliates Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover affiliate-table mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Code</th>
                            <th>Commission %</th>
                            <th>Status</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($affiliates)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No affiliates found</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($affiliates as $affiliate): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($affiliate['name']) ?></strong></td>
                                <td><?= htmlspecialchars($affiliate['email']) ?></td>
                                <td><?= htmlspecialchars($affiliate['phone'] ?? 'N/A') ?></td>
                                <td>
                                    <code style="background: #f0f0f0; padding: 0.25rem 0.5rem;">
                                        <?= htmlspecialchars($affiliate['code']) ?>
                                    </code>
                                </td>
                                <td><?= $affiliate['commission_rate'] ?>%</td>
                                <td>
                                    <span class="badge status-badge 
                                        <?php 
                                            if ($affiliate['status'] === 'approved') echo 'bg-success';
                                            elseif ($affiliate['status'] === 'pending') echo 'bg-warning text-dark';
                                            elseif ($affiliate['status'] === 'rejected') echo 'bg-danger';
                                        ?>
                                    ">
                                        <?= ucfirst($affiliate['status']) ?>
                                    </span>
                                </td>
                                <td><small><?= date('M d, Y', strtotime($affiliate['created_at'])) ?></small></td>
                                <td>
                                    <?php if ($affiliate['status'] === 'pending'): ?>
                                        <button class="btn btn-sm btn-success action-btn me-1" onclick="approveAffiliate(<?= $affiliate['id'] ?>)">
                                            <i class="bi bi-check-circle"></i> Approve
                                        </button>
                                        <button class="btn btn-sm btn-danger action-btn" onclick="rejectAffiliate(<?= $affiliate['id'] ?>)">
                                            <i class="bi bi-x-circle"></i> Reject
                                        </button>
                                    <?php elseif ($affiliate['status'] === 'approved'): ?>
                                        <button class="btn btn-sm btn-warning action-btn" onclick="revokeAffiliate(<?= $affiliate['id'] ?>)">
                                            <i class="bi bi-ban"></i> Revoke
                                        </button>
                                    <?php endif; ?>
                                    <button class="btn btn-sm btn-info action-btn" onclick="viewStats(<?= $affiliate['id'] ?>)">
                                        <i class="bi bi-bar-chart"></i> Stats
                                    </button>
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
function approveAffiliate(id) {
    if (!confirm('Approve this affiliate?')) return;
    fetch('/trans/affiliate_action.php', {
        method: 'POST',
        body: new URLSearchParams({
            action: 'approve',
            affiliate_id: id
        })
    }).then(r => r.json()).then(data => {
        if (data.success) {
            alert('Affiliate approved!');
            location.reload();
        } else {
            alert('Error: ' + (data.error || 'Unknown error'));
        }
    }).catch(err => alert('Error: ' + err));
}

function rejectAffiliate(id) {
    const reason = prompt('Rejection reason (optional):');
    if (reason === null) return;
    fetch('/trans/affiliate_action.php', {
        method: 'POST',
        body: new URLSearchParams({
            action: 'reject',
            affiliate_id: id,
            reason: reason
        })
    }).then(r => r.json()).then(data => {
        if (data.success) {
            alert('Affiliate rejected');
            location.reload();
        } else {
            alert('Error: ' + (data.error || 'Unknown error'));
        }
    }).catch(err => alert('Error: ' + err));
}

function revokeAffiliate(id) {
    if (!confirm('Revoke this affiliate? They will no longer earn commissions.')) return;
    fetch('/trans/affiliate_action.php', {
        method: 'POST',
        body: new URLSearchParams({
            action: 'revoke',
            affiliate_id: id
        })
    }).then(r => r.json()).then(data => {
        if (data.success) {
            alert('Affiliate revoked');
            location.reload();
        } else {
            alert('Error: ' + (data.error || 'Unknown error'));
        }
    }).catch(err => alert('Error: ' + err));
}

function viewStats(id) {
    // Redirect to affiliate stats page
    window.location.href = '/admin/affiliate_stats.php?id=' + id;
}
</script>

</body>
</html>
