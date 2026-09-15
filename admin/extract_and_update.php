<?php
/**
 * Extract ZIP files and update database paths
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$optimizedDir = __DIR__ . '/../uploads/optimized/';

echo "Checking for ZIP files in $optimizedDir\n";

// Find all ZIP files
$zipFiles = glob($optimizedDir . '*.zip');

if (empty($zipFiles)) {
    echo "No ZIP files found. Please upload and extract your image ZIP files first.\n";
    exit;
}

echo "Found " . count($zipFiles) . " ZIP files:\n";
foreach ($zipFiles as $zipFile) {
    echo "- " . basename($zipFile) . "\n";
}

// Extract each ZIP file
foreach ($zipFiles as $zipFile) {
    $zip = new ZipArchive();
    if ($zip->open($zipFile) === TRUE) {
        echo "\nExtracting " . basename($zipFile) . "...\n";
        $zip->extractTo($optimizedDir);
        $zip->close();
        echo "✓ Extracted " . basename($zipFile) . "\n";

        // Optionally delete the ZIP after extraction
        // unlink($zipFile);
    } else {
        echo "✗ Failed to extract " . basename($zipFile) . "\n";
    }
}

echo "\nExtraction complete!\n";

// Now count the extracted images
$imageCount = 0;
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($optimizedDir));
foreach ($iterator as $file) {
    if ($file->isFile() && in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        $imageCount++;
    }
}

echo "Found $imageCount images in optimized directory\n";
echo "\nNow run update_db_paths.php to update the database paths.\n";
?>