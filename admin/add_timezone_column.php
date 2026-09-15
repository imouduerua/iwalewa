<?php
// Script to add user_timezone column to newsletter_log table
require '../db/connection.php';

$sql = "ALTER TABLE newsletter_log ADD COLUMN user_timezone VARCHAR(50) DEFAULT 'Africa/Lagos'";

if ($connect->query($sql)) {
    echo "✓ Column user_timezone added to newsletter_log table successfully.\n";
} else {
    // Check if column already exists
    if (strpos($connect->error, "Duplicate column name") !== false || 
        strpos($connect->error, "already exists") !== false) {
        echo "✓ Column user_timezone already exists in newsletter_log table.\n";
    } else {
        echo "✗ Error: " . $connect->error . "\n";
        exit(1);
    }
}

// Verify the column exists
$result = $connect->query("DESCRIBE newsletter_log");
$columnExists = false;
while ($row = $result->fetch_assoc()) {
    if ($row['Field'] === 'user_timezone') {
        $columnExists = true;
        break;
    }
}

if ($columnExists) {
    echo "✓ Verification: user_timezone column confirmed in table schema.\n";
} else {
    echo "✗ Verification failed: user_timezone column not found.\n";
    exit(1);
}
?>
