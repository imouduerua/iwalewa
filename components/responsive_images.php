<?php
/**
 * Responsive Images Helper Functions
 * Generates optimized image URLs with multiple sizes for different devices
 * Uses our custom optimization proxy for compression and lazy loading
 */

/**
 * Generate responsive image srcset from Cloudinary or local path
 * Uses our custom optimization proxy for compression
 * 
 * @param string $imageUrl Full image URL or local path
 * @param string $altText Alt text for accessibility
 * @param array $sizes Optional array of custom sizes ['small' => 400, 'medium' => 800, 'large' => 1200]
 * @param string $imageType Type of image: 'product', 'artist', 'blog' (affects dimensions)
 * @return string HTML img tag with srcset and sizes attribute
 */
function getResponsiveImage($imageUrl, $altText = '', $imageType = 'product', $lazy = true) {
    if (empty($imageUrl)) {
        return '<img src="images/placeholder.jpg" alt="' . htmlspecialchars($altText) . '" loading="lazy" class="img-fluid">';
    }

    // Determine if it's a Cloudinary URL
    $isCloudinary = false;
    if (strpos($imageUrl, 'http://') === 0 || strpos($imageUrl, 'https://') === 0) {
        $isCloudinary = (strpos($imageUrl, 'res.cloudinary.com') !== false);
    }

    if ($isCloudinary) {
        // Generate responsive sizes based on image type using our optimization proxy
        $sizes = [];
        switch ($imageType) {
            case 'artist':
                $sizes = ['200' => 200, '400' => 400, '600' => 600];
                break;
            case 'blog':
            case 'product':
            default:
                $sizes = ['400' => 400, '800' => 800, '1200' => 1200];
                break;
        }

        // Build srcset URLs using our optimization proxy
        $srcset = [];
        foreach ($sizes as $label => $width) {
            $optimizedUrl = '/optimize.php?url=' . urlencode($imageUrl) . '&w=' . $width . '&q=85';
            $srcset[] = $optimizedUrl . ' ' . $width . 'w';
        }
        $srcsetStr = implode(', ', $srcset);

        // Default image (medium size)
        $defaultUrl = '/optimize.php?url=' . urlencode($imageUrl) . '&w=800&q=85';
        $lazyAttr = $lazy ? 'loading="lazy"' : '';
        
        // Determine sizes media query based on image type
        $sizesAttr = '(max-width: 576px) 100vw, (max-width: 768px) 50vw, 33vw';
        if ($imageType === 'product') {
            $sizesAttr = '(max-width: 768px) 100vw, (max-width: 1200px) 50vw, 800px';
        }

        return <<<HTML
<img 
    src="{$defaultUrl}" 
    srcset="{$srcsetStr}"
    sizes="{$sizesAttr}"
    alt="{$altText}"
    {$lazyAttr}
    class="img-fluid"
    decoding="async"
>
HTML;
    } else {
        // Local image - use as-is with lazy loading
        $lazyAttr = $lazy ? 'loading="lazy"' : '';
        return '<img src="' . htmlspecialchars($imageUrl) . '" alt="' . htmlspecialchars($altText) . '" ' . $lazyAttr . ' class="img-fluid" decoding="async">';
    }
}

/**
 * Get optimized Cloudinary URL with auto quality and format
 * For use in background-image CSS
 * 
 * @param string $imageUrl Original image URL
 * @param int $width Optional width for resizing
 * @return string Optimized URL
 */
function getOptimizedImageUrl($imageUrl, $width = null) {
    if (empty($imageUrl)) {
        return 'images/placeholder.jpg';
    }

    if (strpos($imageUrl, 'res.cloudinary.com') !== false) {
        // Use our optimization proxy instead of Cloudinary transforms
        $params = 'url=' . urlencode($imageUrl) . '&q=85';
        if ($width) {
            $params .= '&w=' . $width;
        }
        return '/optimize.php?' . $params;
    }
    
    return $imageUrl;
}

/**
 * Generate CSS background-image URL with lazy loading via Intersection Observer
 * 
 * @param string $imageUrl Original image URL
 * @param int $width Optional width
 * @return array Array with ['url' => url, 'id' => elementId]
 */
function getLazyBackgroundImageUrl($imageUrl, $width = null) {
    $optimized = getOptimizedImageUrl($imageUrl, $width);
    return [
        'url' => $optimized,
        'placeholder' => 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 400 400%22%3E%3Crect fill=%22%23f0f0f0%22 width=%22400%22 height=%22400%22/%3E%3C/svg%3E'
    ];
}
?>
