<?php
require_once '../db/connection.php';

// Check a few sample records to see what the URLs look like
echo "Sample Cloudinary URLs from artworks table:\n";
$result = $connect->query("SELECT id, image FROM artworks WHERE image LIKE '%cloudinary%' LIMIT 5");
while ($row = $result->fetch_assoc()) {
    echo "ID {$row['id']}: {$row['image']}\n";
}

echo "\nSample local files:\n";
$files = glob('../uploads/optimized/*.*');
for ($i = 0; $i < 5 && $i < count($files); $i++) {
    echo basename($files[$i]) . "\n";
}
?>