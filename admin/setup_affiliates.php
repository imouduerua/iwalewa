<?php
// admin/setup_affiliates.php - One-click setup for affiliate tables
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: logina');
    exit;
}

require_once __DIR__ . '/../db/connection.php';

$setup_messages = [];
$setup_errors = [];

// Create affiliates table if it doesn't exist
$affiliates_sql = "
CREATE TABLE IF NOT EXISTS affiliates (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(50) DEFAULT NULL,
  code VARCHAR(50) NOT NULL UNIQUE,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  commission_rate DECIMAL(5,2) NOT NULL DEFAULT 10.00,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

if ($connect->query($affiliates_sql)) {
    $setup_messages[] = "✓ Affiliates table ready";
} else {
    $setup_errors[] = "Affiliates table error: " . $connect->error;
}

// Add affiliate columns to orders table if they don't exist
$check_columns = $connect->query("SHOW COLUMNS FROM orders LIKE 'affiliate_id'");
if ($check_columns && $check_columns->num_rows === 0) {
    $alter_orders_sql = "
    ALTER TABLE orders 
    ADD COLUMN affiliate_code VARCHAR(50) NULL AFTER payment_id,
    ADD COLUMN affiliate_id INT UNSIGNED NULL AFTER affiliate_code;
    ";
    if ($connect->query($alter_orders_sql)) {
        $setup_messages[] = "✓ Added affiliate columns to orders table";
    } else {
        $setup_errors[] = "Orders table modification error: " . $connect->error;
    }
} else {
    $setup_messages[] = "✓ Orders table already has affiliate columns";
}

// Create commissions table if it doesn't exist
$commissions_sql = "
CREATE TABLE IF NOT EXISTS commissions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  affiliate_id INT UNSIGNED NOT NULL,
  order_id INT UNSIGNED NOT NULL,
  sales_amount DECIMAL(10, 2) NOT NULL,
  commission_rate DECIMAL(5, 2) NOT NULL,
  commission_amount DECIMAL(10, 2) NOT NULL,
  status ENUM('pending', 'approved', 'paid') NOT NULL DEFAULT 'pending',
  paid_date DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL DEFAULT NULL,
  INDEX idx_affiliate_id (affiliate_id),
  INDEX idx_order_id (order_id),
  INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

if ($connect->query($commissions_sql)) {
    $setup_messages[] = "✓ Commissions table ready";
} else {
    $setup_errors[] = "Commissions table error: " . $connect->error;
}

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Affiliate Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-hammer"></i> Affiliate Programme Setup</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($setup_messages)): ?>
                    <div class="alert alert-success">
                        <?php foreach ($setup_messages as $msg): ?>
                        <div><?= $msg ?></div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($setup_errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($setup_errors as $err): ?>
                        <div><strong>Error:</strong> <?= $err ?></div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (empty($setup_errors)): ?>
                    <div class="alert alert-success">
                        <h5><i class="bi bi-check-circle-fill"></i> All systems ready!</h5>
                        <p class="mb-0">The affiliate programme tables have been set up successfully. You can now:</p>
                        <ul class="mb-0 mt-2">
                            <li>Approve/reject affiliate applications</li>
                            <li>Track commissions</li>
                            <li>Process payouts</li>
                        </ul>
                    </div>
                    <?php else: ?>
                    <p class="text-danger"><strong>Some setup issues were encountered.</strong> Please check the errors above and contact support if needed.</p>
                    <?php endif; ?>
                    
                    <a href="affiliates" class="btn btn-primary mt-3">
                        <i class="bi bi-arrow-right"></i> Go to Affiliates
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
