<?php
// Session destroy endpoint
session_start();
$_SESSION = [];
session_destroy();
echo json_encode(['success' => true]);
?>
