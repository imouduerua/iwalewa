<?php
// Revert: Drop user_timezone column
require '../db/connection.php';

$sql = "ALTER TABLE newsletter_log DROP COLUMN user_timezone";

if ($connect->query($sql)) {
    echo "✓ Column user_timezone removed from newsletter_log table.\n";
} else {
    echo "✓ Column already removed or doesn't exist (OK to continue).\n";
}
?>
