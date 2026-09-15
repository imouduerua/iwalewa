<?php
// migrate_images_to_cloudinary.php
require_once __DIR__ . '/../db/connection.php';
require_once 'config_cloudinary.php';

function is_cloudinary_url($url) {
    return strpos($url, 'res.cloudinary.com') !== false;
}

$query = $connect->query("SELECT id, image, image1, image2 FROM artworks");
while ($row = $query->fetch_assoc()) {
    $id = $row['id'];
    $fields = ['image', 'image1', 'image2'];
    $updates = [];
    foreach ($fields as $field) {
        $val = $row[$field];
        if ($val && !is_cloudinary_url($val)) {
            $localPath = realpath(__DIR__ . '/../uploads/' . $val);
            if ($localPath && file_exists($localPath)) {
                try {
                    $upload = $cloudinary->uploadApi()->upload($localPath, [
                        'folder' => 'iwalewa/products',
                        'resource_type' => 'image',
                        'quality' => 'auto',
                        'format' => 'auto',
                        'width' => 1200,
                        'height' => 1200,
                        'crop' => 'limit'
                    ]);
                    $url = $upload['secure_url'] ?? null;
                    if ($url) {
                        $updates[$field] = $url;
                        echo "Uploaded $val for artwork $id: $url\n";
                    }
                } catch (Exception $e) {
                    echo "Failed to upload $val for artwork $id: " . $e->getMessage() . "\n";
                }
            }
        }
    }
    if ($updates) {
        $set = [];
        foreach ($updates as $f => $v) {
            $set[] = "$f='" . $connect->real_escape_string($v) . "'";
        }
        $sql = "UPDATE artworks SET " . implode(", ", $set) . " WHERE id=$id";
        $connect->query($sql);
    }
}
echo "Migration complete.";
