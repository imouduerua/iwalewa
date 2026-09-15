<?php
session_start();
require_once('private_gallery_config.php');

// Check if password has been authenticated
$authenticated = isset($_SESSION['gallery_authenticated']) && $_SESSION['gallery_authenticated'] === true;

// Handle password submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gallery_password'])) {
    $submitted_password = isset($_POST['gallery_password']) ? $_POST['gallery_password'] : '';
    
    if ($submitted_password === $GALLERY_PASSWORD) {
        $_SESSION['gallery_authenticated'] = true;
        $authenticated = true;
    } else {
        $error_message = "Incorrect password. Please try again.";
    }
}

// Get artworks
$artworks = $GALLERY_ARTWORKS;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Private Gallery - Iwalewa</title>
    
    <!-- CSS Dependencies -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"/>
    
    <style>
        * {
            font-family: 'Commissioner', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        
        .container-main {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        /* Password Form Styles */
        .auth-box {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            padding: 50px 40px;
            max-width: 450px;
            width: 100%;
            text-align: center;
        }
        
        .auth-box h2 {
            background: linear-gradient(to right, red, purple);
            -webkit-text-fill-color: transparent;
            -webkit-background-clip: text;
            background-clip: text;
            margin-bottom: 10px;
            font-weight: bold;
        }
        
        .auth-box p {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .form-control {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        
        .form-control:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }
        
        .btn-auth {
            background: linear-gradient(to right, red, purple);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: bold;
            width: 100%;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(220, 53, 69, 0.3);
            color: white;
        }
        
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
        
        .lock-icon {
            font-size: 48px;
            color: #dc3545;
            margin-bottom: 20px;
        }
        
        /* Gallery Styles */
        .gallery-header {
            text-align: center;
            margin-bottom: 50px;
            margin-top: 30px;
        }
        
        .gallery-header h1 {
            background: linear-gradient(to right, red, purple);
            -webkit-text-fill-color: transparent;
            -webkit-background-clip: text;
            background-clip: text;
            font-weight: bold;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .gallery-header p {
            color: #666;
            font-size: 16px;
        }
        
        
        .gallery-header h1 {
            background: linear-gradient(to right, red, purple);
            -webkit-text-fill-color: transparent;
            -webkit-background-clip: text;
            background-clip: text;
            font-weight: bold;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .gallery-header p {
            color: #666;
            font-size: 16px;
        }
        
        /* Artist Section */
        .artist-section {
            margin-bottom: 80px;
            padding: 40px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .artist-header {
            display: block;
            margin-bottom: 40px;
        }
        
        .artist-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 60px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .artist-info h2 {
            background: linear-gradient(to right, red, purple);
            -webkit-text-fill-color: transparent;
            -webkit-background-clip: text;
            background-clip: text;
            font-weight: bold;
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .artist-info p {
            color: #666;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 0;
        }
        
        .artist-works {
            margin-top: 40px;
            padding-top: 40px;
            border-top: 2px solid #eee;
        }
        
        .artist-works h3 {
            color: #333;
            font-weight: bold;
            margin-bottom: 25px;
            font-size: 1.3rem;
        }
        
        .art-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
        
        .art-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }
        
        .art-image-container {
            position: relative;
            width: 100%;
            padding-bottom: 100%; /* 1:1 aspect ratio */
            overflow: hidden;
            background: #f0f0f0;
        }
        
        .art-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .art-card:hover .art-image {
            transform: scale(1.05);
        }
        
        .art-info {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        
        .art-title {
            font-weight: bold;
            font-size: 18px;
            color: #333;
            margin-bottom: 8px;
        }
        
        .art-meta {
            color: #999;
            font-size: 12px;
            margin-bottom: 10px;
        }
        
        .art-artist {
            color: #666;
            font-weight: 500;
            font-size: 14px;
            margin-bottom: 8px;
        }
        
        .art-description {
            color: #777;
            font-size: 13px;
            line-height: 1.5;
            flex: 1;
            margin-bottom: 15px;
        }
        
        .btn-view {
            background: linear-gradient(to right, red, purple);
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            transition: opacity 0.2s;
            align-self: flex-start;
        }
        
        .btn-view:hover {
            opacity: 0.9;
        }
        
        .logout-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            box-shadow: 0 2px 10px rgba(220, 53, 69, 0.3);
        }
        
        .logout-btn:hover {
            background: #c82333;
        }
        
        @media (max-width: 768px) {
            .gallery-header h1 {
                font-size: 1.8rem;
            }
            
            .art-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 20px;
            }
            
            .auth-box {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container-main">
        <?php if (!$authenticated): ?>
            <!-- Password Authentication Form -->
            <div class="auth-box">
                <div class="lock-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <h2>Private Gallery</h2>
                <p>This gallery is password protected.<br>Please enter the password to continue.</p>
                
                <?php if (isset($error_message)): ?>
                    <div class="error-message">
                        <strong>Error:</strong> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    <input 
                        type="password" 
                        name="gallery_password" 
                        class="form-control" 
                        placeholder="Enter password" 
                        required 
                        autofocus
                    >
                    <button type="submit" class="btn-auth">
                        <i class="fas fa-arrow-right me-2"></i>Access Gallery
                    </button>
                </form>
            </div>
        <?php else: ?>
            <!-- Gallery Display -->
            <div class="container">
                <button class="logout-btn" onclick="logout()">
                    <i class="fas fa-sign-out-alt me-2"></i>Exit
                </button>
                
                <div class="gallery-header">
                    <h1>Private Art Collection</h1>
                    <p>Exclusive curated artworks for you</p>
                </div>
                
                <!-- Letter to Mr. Ekugo -->
                <div style="background: white; padding: 40px; border-radius: 12px; margin-bottom: 50px; box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1); max-width: 800px; margin-left: auto; margin-right: auto;">
                    <p style="color: #333; font-size: 15px; line-height: 1.8; margin-bottom: 20px;">Dear Mr. Ekugo,</p>
                    <p style="color: #666; font-size: 15px; line-height: 1.8; margin-bottom: 15px;">Thank you for visiting Iwalewa Gallery and for the time you spent engaging with these remarkable works. It was a pleasure to witness your discerning eye and thoughtful approach to building your collection. We are honored to partner with you on this collector's journey and have curated this private selection based on the pieces that resonated most deeply with you during your visit.</p>
                    <p style="color: #666; font-size: 15px; line-height: 1.8; margin-bottom: 20px;">Each work represents exceptional artistic merit and a unique opportunity to acquire museum-quality contemporary African art. We look forward to continuing this conversation.</p>
                    <p style="color: #333; font-size: 15px; margin-bottom: 0;">Warm regards,<br><strong>Iwalewa Gallery</strong></p>
                </div>
                
                <?php if (empty($artworks)): ?>
                    <div class="text-center py-5">
                        <p class="text-muted">No artworks available at this time.</p>
                    </div>
                <?php else: ?>
                    <?php
                    // Group artworks by artist
                    $artworksByArtist = [];
                    foreach ($artworks as $artwork) {
                        $artist = $artwork['artist'];
                        if (!isset($artworksByArtist[$artist])) {
                            $artworksByArtist[$artist] = [];
                        }
                        $artworksByArtist[$artist][] = $artwork;
                    }
                    ?>
                    
                    <?php foreach ($artworksByArtist as $artistName => $artistWorks): ?>
                        <div class="artist-section">
                            <!-- Artist Header -->
                            <div class="artist-header">
                                <div class="artist-info">
                                    <h2><?php echo htmlspecialchars($artistName); ?></h2>
                                    <p>
                                        <?php 
                                        echo isset($ARTISTS_INFO[$artistName]) 
                                            ? htmlspecialchars($ARTISTS_INFO[$artistName]['bio'])
                                            : 'A talented artist in our collection.';
                                        ?>
                                    </p>
                                </div>
                            </div>
                            
                            <!-- Artist's Artworks -->
                            <div class="artist-works">
                                <h3>Works by <?php echo htmlspecialchars($artistName); ?></h3>
                                <div class="art-grid">
                                    <?php foreach ($artistWorks as $artwork): ?>
                                        <div class="art-card">
                                            <div class="art-image-container">
                                                <img 
                                                    src="pics/<?php echo htmlspecialchars($artwork['image']); ?>" 
                                                    alt="<?php echo htmlspecialchars($artwork['title']); ?>" 
                                                    class="art-image"
                                                    data-fancybox="gallery"
                                                    data-caption="<?php echo htmlspecialchars($artwork['title']); ?>"
                                                >
                                            </div>
                                            <div class="art-info">
                                                <div class="art-title"><?php echo htmlspecialchars($artwork['title']); ?></div>
                                                <div class="art-meta"><?php echo htmlspecialchars($artwork['year']); ?></div>
                                                <div class="art-description"><?php echo htmlspecialchars($artwork['description']); ?></div>
                                                <a href="#" class="btn-view" onclick="alert('Contact gallery for more information')">
                                                    <i class="fas fa-info-circle me-1"></i>Details
                                                </a>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    
    <script>
        function logout() {
            if (confirm('Are you sure you want to exit the gallery?')) {
                // Destroy session on server
                fetch('private_gallery_logout', { method: 'POST' })
                    .then(() => {
                        // Hide gallery and show password form immediately
                        const gallery = document.querySelector('.container');
                        const authBox = document.querySelector('.auth-box');
                        const passwordInput = document.querySelector('input[name="gallery_password"]');
                        
                        if (gallery) gallery.style.display = 'none';
                        if (authBox) authBox.style.display = 'flex';
                        if (passwordInput) {
                            passwordInput.value = '';
                            passwordInput.focus();
                        }
                    })
                    .catch(() => {
                        // On error, still show the password form
                        const gallery = document.querySelector('.container');
                        const authBox = document.querySelector('.auth-box');
                        const passwordInput = document.querySelector('input[name="gallery_password"]');
                        
                        if (gallery) gallery.style.display = 'none';
                        if (authBox) authBox.style.display = 'flex';
                        if (passwordInput) {
                            passwordInput.value = '';
                            passwordInput.focus();
                        }
                    });
            }
        }
        
        // Initialize Fancybox
        Fancybox.bind('[data-fancybox="gallery"]', {
            on: {
                reveal: (fancybox, slide) => {
                    // Optional: add custom behavior
                }
            }
        });
    </script>
</body>
</html>
