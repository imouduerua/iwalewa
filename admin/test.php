<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo 'POST OK';
} else {
    echo 'GET OK';
}
?>