<?php
require_once __DIR__ . '/../db/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method not allowed';
    exit;
}

$order_id = trim($_POST['order_id'] ?? '');
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$reason = trim($_POST['reason'] ?? '');
$outcome = trim($_POST['outcome'] ?? '');

if (!$order_id || !$name || !$email || !$reason) {
    header('Location: /iwalewa/returns-request.php?success=0');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: /iwalewa/returns-request.php?success=0');
    exit;
}

// Try inserting into DB table `returns_requests` if it exists
$inserted = false;
try {
    $test = $connect->query("SHOW TABLES LIKE 'returns_requests'");
    if ($test && $test->num_rows > 0) {
        $stmt = $connect->prepare("INSERT INTO returns_requests (order_id, customer_name, email, preferred_outcome, reason) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param('sssss', $order_id, $name, $email, $outcome, $reason);
            if ($stmt->execute()) {
                $inserted = true;
            }
            $stmt->close();
        }
    }
} catch (Exception $e) {
    // ignore and fallback to CSV
}

if (!$inserted) {
    // Append to uploads/returns.csv (create if not exists)
    $uploadsDir = __DIR__ . '/../uploads';
    if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);
    $file = $uploadsDir . '/returns.csv';
    $fh = fopen($file, 'a');
    if ($fh) {
        // CSV: timestamp,order_id,name,email,outcome,reason
        $row = [date('c'), $order_id, $name, $email, $outcome, $reason];
        fputcsv($fh, $row);
        fclose($fh);
    }
}

// Optionally, send an internal notification email (disabled by default)
// mail('support@iwalewa.com', "Return request: $order_id", implode("\n", $row));

header('Location: /iwalewa/returns-request.php?success=1');
exit;
