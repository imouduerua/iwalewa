<?php
// config_cloudinary.php
require_once __DIR__ . '/../vendor/autoload.php';
use Cloudinary\Cloudinary;

$cloudinary = new Cloudinary([
    'cloud' => [
        'cloud_name' => 'due7vsgcs',
        'api_key'    => '783847964994515',
        'api_secret' => '0xuSESoGY0159jhhlmXQp3QUJPI',
    ],
    'url' => [
        'secure' => true
    ]
]);
