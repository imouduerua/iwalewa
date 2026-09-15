<?php
require '../db/connection.php';

$sql = "ALTER TABLE newsletter_log ADD COLUMN user_timezone VARCHAR(100) DEFAULT 'Africa/Lagos'";
if ($connect->query($sql)) {
    echo "✓ Column user_timezone added to newsletter_log table.\n";
} else {
    if (strpos($connect->error, 'Duplicate column name') !== false || strpos($connect->error, 'already exists') !== false) {
        echo "✓ Column user_timezone already exists.\n";
    } else {
        echo "✗ Error adding column: " . $connect->error . "\n";
        exit(1);
    }
}

// Verify
$res = $connect->query("DESCRIBE newsletter_log");
$found = false;
while ($r = $res->fetch_assoc()) {
    if ($r['Field'] === 'user_timezone') { $found = true; break; }
}
if ($found) echo "✓ Verification passed: user_timezone present.\n"; else { echo "✗ Verification failed.\n"; exit(1); }
?>