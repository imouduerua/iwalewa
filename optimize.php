<?php
/**
 * Image Optimization Proxy
 * Serves optimized versions of images with compression and resizing
 * Usage: /optimize.php?url=<image_url>&w=<width>&q=<quality>
 */

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set headers for caching
header('Cache-Control: public, max-age=86400'); // 24 hours
header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 86400) . ' GMT');

// Get parameters
$url = $_GET['url'] ?? '';
$width = (int)($_GET['w'] ?? 800);
$quality = (int)($_GET['q'] ?? 85);

// Validate inputs
if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
    http_response_code(400);
    die('Invalid URL parameter');
}

if ($width < 100 || $width > 2000) {
    $width = 800; // Default
}

if ($quality < 10 || $quality > 100) {
    $quality = 85; // Default
}

// Only allow images from trusted domains
$allowed_domains = [
    'res.cloudinary.com',
    'iwalewagallery.com',
    $_SERVER['HTTP_HOST'] ?? 'localhost'
];

$parsed_url = parse_url($url);
$host = $parsed_url['host'] ?? '';

$allowed = false;
foreach ($allowed_domains as $domain) {
    if (strpos($host, $domain) !== false) {
        $allowed = true;
        break;
    }
}

if (!$allowed) {
    http_response_code(403);
    die('Domain not allowed');
}

// Fetch the image
$context = stream_context_create([
    'http' => [
        'timeout' => 10,
        'user_agent' => 'Image Optimizer/1.0'
    ]
]);

$image_data = @file_get_contents($url, false, $context);

if ($image_data === false) {
    http_response_code(404);
    die('Could not fetch image');
}

// Create image resource from data
$image = @imagecreatefromstring($image_data);

if (!$image) {
    http_response_code(500);
    die('Invalid image format');
}

// Get original dimensions
$original_width = imagesx($image);
$original_height = imagesy($image);

// Calculate new dimensions (maintain aspect ratio)
$aspect_ratio = $original_height / $original_width;
$new_height = (int)($width * $aspect_ratio);

// Only resize if the new width is smaller than original
if ($width < $original_width) {
    $resized_image = imagecreatetruecolor($width, $new_height);

    // Preserve transparency for PNG/GIF
    if (function_exists('imagealphablending') && function_exists('imagesavealpha')) {
        imagealphablending($resized_image, false);
        imagesavealpha($resized_image, true);
    }

    imagecopyresampled($resized_image, $image, 0, 0, 0, 0, $width, $new_height, $original_width, $original_height);
    imagedestroy($image);
    $image = $resized_image;
}

// Output optimized image
header('Content-Type: image/jpeg');
imagejpeg($image, null, $quality);
imagedestroy($image);
?>