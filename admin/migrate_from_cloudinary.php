<?php
/**
 * Migrate Images from Cloudinary to Local Storage
 * Downloads all Cloudinary images and updates database to use local paths
 * This eliminates Cloudinary bandwidth costs entirely
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../db/connection.php';
// Note: We don't need Cloudinary SDK for downloading images

// Create local images directory if it doesn't exist
$localImagesDir = __DIR__ . '/../uploads/optimized/';
if (!is_dir($localImagesDir)) {
    mkdir($localImagesDir, 0755, true);
}

function downloadImage($cloudinaryUrl, $localPath) {
    $context = stream_context_create([
        'http' => [
            'timeout' => 30,
            'user_agent' => 'Image Migration/1.0'
        ]
    ]);

    $imageData = @file_get_contents($cloudinaryUrl, false, $context);
    if ($imageData === false) {
        return false;
    }

    // For now, just save the image as-is (without GD optimization)
    // You can optimize later by enabling GD extension in php.ini
    $success = file_put_contents($localPath, $imageData);

    return $success !== false;
}

function isCloudinaryUrl($url) {
    return strpos($url, 'res.cloudinary.com') !== false;
}

// Tables and fields to migrate
$tables = [
    'artworks' => ['image', 'image1', 'image2'],
    'artists' => ['image'] // Artists table only has 'image' column
];

$migratedCount = 0;
$failedCount = 0;

foreach ($tables as $table => $fields) {
    echo "Processing table: $table\n";

    // Get all records with Cloudinary URLs
    $query = $connect->query("SELECT id, " . implode(', ', $fields) . " FROM $table");
    while ($row = $query->fetch_assoc()) {
        $id = $row['id'];
        $updates = [];

        foreach ($fields as $field) {
            $url = $row[$field];
            if (!empty($url) && isCloudinaryUrl($url)) {
                // Generate local filename
                $urlParts = parse_url($url);
                $pathParts = explode('/', $urlParts['path']);
                $filename = end($pathParts);
                if (empty($filename) || !preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $filename)) {
                    $filename = 'image_' . $id . '_' . $field . '.jpg';
                }

                $localPath = $localImagesDir . $filename;

                echo "Downloading: $url → $localPath\n";

                if (downloadImage($url, $localPath)) {
                    // Update database with local path
                    $updates[$field] = 'optimized/' . $filename;
                    $migratedCount++;
                    echo "✓ Migrated $field for $table ID $id\n";
                } else {
                    $failedCount++;
                    echo "✗ Failed to download $url\n";
                }
            }
        }

        // Update database if we have changes
        if (!empty($updates)) {
            $setParts = [];
            foreach ($updates as $field => $value) {
                $setParts[] = "$field = '" . $connect->real_escape_string($value) . "'";
            }
            $sql = "UPDATE $table SET " . implode(', ', $setParts) . " WHERE id = $id";
            $connect->query($sql);
        }
    }
}

echo "\nMigration Summary:\n";
echo "Successfully migrated: $migratedCount images\n";
echo "Failed: $failedCount images\n";
echo "Local images stored in: $localImagesDir\n";
echo "\nNext steps:\n";
echo "1. Test your website to ensure images load correctly\n";
echo "2. Monitor bandwidth usage - should drop to near zero from Cloudinary\n";
echo "3. Optionally delete images from Cloudinary dashboard (backup first!)\n";
echo "4. Update any remaining hardcoded Cloudinary URLs in your code\n";
?>