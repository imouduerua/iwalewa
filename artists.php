<?php
require_once 'db/connection.php';

// Pagination configuration
$itemsPerPage = 10;
$currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = max(0, ($currentPage - 1) * $itemsPerPage);

// Get total count of products (with caching)
$cacheFile = 'cache/product_count.cache';
if (file_exists($cacheFile) && time() - filemtime($cacheFile) < 3600) {
    $totalItems = (int)file_get_contents($cacheFile);
} else {
    $countResult = mysqli_query($connect, "SELECT COUNT(*) as total FROM artworks");
    $totalItems = mysqli_fetch_assoc($countResult)['total'];
    file_put_contents($cacheFile, $totalItems);
}

$totalPages = ceil($totalItems / $itemsPerPage);
$currentPage = min(max(1, $currentPage), $totalPages); // Ensure page is within bounds
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artists</title>
    <link rel="icon" href="https://iwalewagallery.com/pics/iwalewa_gallery_of_arts.png" type="image/png">
    <?php include 'components/head.php';?>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="components/mystyles.css">
    
    <style>
        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 1.5rem;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .product-image-container {
            height: 250px;
            overflow: hidden;
            position: relative;
        }
        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .product-image-container:hover .product-image {
            transform: scale(1.1);
        }
        .page-item.active .page-link {
            background-color: #000;
            border-color: #000;
        }
        .page-link {
            color: #000;
        }
        .featured-artists-table {
            height: 400px;
        }
        .artist-name {
            color: #f79621; 
            font-size: 10px;
        }
        .artist-info {
            font-size: 10px;
        }
    </style>
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-6S3D1CSQEV"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-6S3D1CSQEV');
</script>
</head>
<body class="container-fluid" style="font-family: 'Commissioner';">
    <header>
        <?php include 'components/header.php'; ?>
    </header>

    <?php include 'components/offcanvas_sm.php'; ?>

    <div class="container-fluid row">
        <div class="col-12">
            <h3 class="h1" style="background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text;"><b>Artists</b></h3>
            <div class="container px-0">
            <?php
                $result = $connect->query("SELECT id, name FROM artists ORDER BY name ASC");
                if ($result && $result->num_rows > 0) {
                    $artists = [];
                    while ($row = $result->fetch_assoc()) {
                        $artists[] = $row;
                    }
                    $columns = 4;
                    $namesPerColumn = 16;
                    echo '<div class="row g-2">';
                    for ($col = 0; $col < $columns; $col++) {
                        echo '<div class="col-12 col-sm-6 col-md-3 mb-3"><ul class="list-group list-group-flush">';
                        for ($i = 0; $i < $namesPerColumn; $i++) {
                            $index = $col * $namesPerColumn + $i;
                            if ($index < count($artists)) {
                                $artist = $artists[$index];
                                echo '<li class="list-group-item"><a style="text-decoration: none;" class="text-dark" href="artist_description?id=' . urlencode($artist['id']) . '">' . htmlspecialchars($artist['name']) . '</a></li>';
                            }
                        }
                        echo '</ul></div>';
                    }
                    echo '</div>';
                } else {
                    echo '<ul class="list-group list-group-flush"><li class="list-group-item text-center">No artists found</li></ul>';
                }
            ?>
            </div>
        </div>
    </div>

    <footer>
        <?php include 'components/footer.php'; ?>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Enable mobile click toggle for dropdowns
        document.addEventListener("DOMContentLoaded", function () {
            const dropdowns = document.querySelectorAll(".nav-item.dropdown");  
            
            dropdowns.forEach((dropdown) => {
                const toggleLink = dropdown.querySelector(".dropdown-toggle");
                
                toggleLink.addEventListener("click", function (e) {
                    const isMobile = window.innerWidth < 992;
                    if (isMobile) {
                        e.preventDefault();
                        const dropdownMenu = dropdown.querySelector(".dropdown-menu");
                        dropdownMenu.classList.toggle("show");
                    }
                });
                
                // Close the dropdown if clicked outside
                document.addEventListener("click", function (e) {
                    if (!dropdown.contains(e.target)) {
                        const menu = dropdown.querySelector(".dropdown-menu");
                        menu.classList.remove("show");
                    }
                });
            });
        });
        
        // Items per page selector script
        document.getElementById('itemsPerPage').addEventListener('change', function() {
            const itemsPerPage = this.value;
            window.location.href = `?page=1&per_page=${itemsPerPage}`;
        });
        
        // Update copyright year
        const D = new Date(); 
        document.getElementById("demo").innerHTML = D.getFullYear();
    </script>
</body>
</html>