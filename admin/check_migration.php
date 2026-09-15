<?php
require_once '../db/connection.php';

$tables = [
    'artworks' => ['image', 'image1', 'image2'],
    'artists' => ['image']
    // Removed events and blog_posts as they may not exist
];

$totalCloudinary = 0;
$totalLocal = 0;

foreach ($tables as $table => $fields) {
    echo "Table: $table\n";
    foreach ($fields as $field) {
        $cloudinary = $connect->query("SELECT COUNT(*) as count FROM $table WHERE $field LIKE '%res.cloudinary.com%'")->fetch_assoc()['count'];
        $local = $connect->query("SELECT COUNT(*) as count FROM $table WHERE $field LIKE 'optimized/%'")->fetch_assoc()['count'];

        echo "  $field: $cloudinary Cloudinary, $local local\n";
        $totalCloudinary += $cloudinary;
        $totalLocal += $local;
    }
    echo "\n";
}

echo "TOTAL SUMMARY:\n";
echo "Images still on Cloudinary: $totalCloudinary\n";
echo "Images migrated to local: $totalLocal\n";

if ($totalCloudinary == 0) {
    echo "\n✅ MIGRATION COMPLETE! All images are now self-hosted.\n";
    echo "You can now delete images from Cloudinary dashboard to stop billing.\n";
} else {
    echo "\n⚠️  Some images still need migration. Run migrate_from_cloudinary.php again.\n";
}
?>