<?php
/**
 * Update Database to Point to Local Optimized Images
 * After migration, if database was reset, this script updates paths back to local
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../db/connection.php';

$localImagesDir = __DIR__ . '/../uploads/optimized/';

// Get all files in the optimized directory (including subdirectories)
$localImages = [];
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($localImagesDir));
foreach ($iterator as $file) {
    if ($file->isFile() && in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        // Store just the filename, not the full path
        $localImages[] = $file->getFilename();
    }
}

echo "Found " . count($localImages) . " images in uploads/optimized/\n";
echo "Sample local filenames: " . implode(', ', array_slice($localImages, 0, 5)) . "\n\n";

// Tables and fields to update
$tables = [
    'artworks' => ['image', 'image1', 'image2'],
    'artists' => ['image']
];

$updatedCount = 0;

foreach ($tables as $table => $fields) {
    echo "Processing table: $table\n";

    // Get all records
    $query = $connect->query("SELECT id, " . implode(', ', $fields) . " FROM $table");
    while ($row = $query->fetch_assoc()) {
        $id = $row['id'];
        $updates = [];

        foreach ($fields as $field) {
            $currentValue = $row[$field];

            // If it's a Cloudinary URL, try to find the corresponding local file
            if (!empty($currentValue) && strpos($currentValue, 'res.cloudinary.com') !== false) {
                // Extract filename from Cloudinary URL - handle various formats
                $urlParts = parse_url($currentValue);
                $pathParts = explode('/', $urlParts['path']);
                $filename = end($pathParts);

                // Remove any query parameters or extensions if present
                $filename = preg_replace('/\?.*$/', '', $filename); // Remove query string
                $filename = basename($filename); // Ensure we have just the filename

                // Look for this filename in our local images
                $found = false;
                foreach ($localImages as $localFile) {
                    // Try exact match first
                    if ($localFile === $filename) {
                        $updates[$field] = 'optimized/' . $localFile;
                        echo "✓ Updated $table ID $id $field: $currentValue → optimized/$localFile\n";
                        $updatedCount++;
                        $found = true;
                        break;
                    }
                    // Try without extension
                    $filenameNoExt = pathinfo($filename, PATHINFO_FILENAME);
                    $localNoExt = pathinfo($localFile, PATHINFO_FILENAME);
                    if ($filenameNoExt === $localNoExt) {
                        $updates[$field] = 'optimized/' . $localFile;
                        echo "✓ Updated $table ID $id $field (matched without ext): $currentValue → optimized/$localFile\n";
                        $updatedCount++;
                        $found = true;
                        break;
                    }
                }

                if (!$found) {
                    echo "⚠️  Local file not found for $table ID $id $field: $filename (URL: $currentValue)\n";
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

echo "\nUpdate Summary:\n";
echo "Database paths updated: $updatedCount\n";

if ($updatedCount > 0) {
    echo "\n✅ Database updated! Images now point to local optimized paths.\n";
    echo "Test your website to ensure images load correctly.\n";
} else {
    echo "\n⚠️  No updates were made. Check if images exist in uploads/optimized/ folder.\n";
}
?>