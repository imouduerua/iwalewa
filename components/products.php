<?php
require_once 'db/connection.php';
require_once 'responsive_images.php';

// Pagination configuration
$itemsPerPage = 25;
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

// Fetch current USD to NGN exchange rate from exchangerate.host
$exchangeRate = 1500; // fallback
$rateApi = @file_get_contents('https://api.exchangerate.host/latest?base=USD&symbols=NGN');
if ($rateApi !== false) {
    $rateData = json_decode($rateApi, true);
    if (isset($rateData['rates']['NGN'])) {
        $exchangeRate = (float)$rateData['rates']['NGN'];
    }
}

// Fetch products with pagination using prepared statement
$stmt = $connect->prepare("SELECT * FROM artworks ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt->bind_param("ii", $itemsPerPage, $offset);
$stmt->execute();
$bring = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iwalewa Gallery of Arts</title>
    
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
    </style>
</head>
<body style="font-family: 'Commissioner', sans-serif;">
    <div class="container-fluid py-4">
        <div class="row">
            <?php
            if ($bring->num_rows > 0) {
                while ($row = $bring->fetch_assoc()) {
                    $id = $row['id'];
                    $title = htmlspecialchars($row['title']);
                    $description = htmlspecialchars($row['description']);
                    $price = number_format($row['price'], 2);
                    $naira = number_format($row['price'] * $exchangeRate, 2);
                    $stock = $row['stock'];
                    $image = $row['image']; // Do not htmlspecialchars here, let HTML handle it in the attribute
                    $artist = htmlspecialchars($row['artist']);
                    
                    // Handle image path
                    $imagePath = '';
                    if (!empty($image)) {
                      if (strpos($image, 'http://') === 0 || strpos($image, 'https://') === 0) {
                        // Cloudinary URL - use optimization proxy
                        $imagePath = getOptimizedImageUrl($image, 400);
                      } else {
                        // Local path from database
                        $imagePath = "uploads/$image";
                      }
                    } else {
                      $imagePath = "images/placeholder.jpg";
                    }
                    
                    echo <<<HTML
                    <div class="col-sm-3 col-md-4 col-lg-3 mt-4 mb-4">
                        <div class="card product-card h-100 border-0">
                            <div class="product-image-container">
                                <a href="product_descriptions?id=$id">
                                    <img src="$imagePath" alt="$title" class="product-image">
                                </a>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">$title</h5>
                                <p class="text-muted">$artist</p>
                                <p class="card-text">$description</p>
                            </div>
                            <div class="card-footer bg-white border-top-0">
                                <div class="d-flex justify-content-end align-items-end">
                                    <a href="product_descriptions?id=$id" class="btn btn-sm btn-outline-dark">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    HTML;
                }
            } else {
                echo '<div class="col-12 text-center py-5"><h4>No artworks found</h4></div>';
            }
            ?>
        </div>
        
        <!-- Advanced Pagination -->
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <!-- First Page -->
                <?php if ($currentPage > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=1" aria-label="First">
                            <span aria-hidden="true">&laquo;&laquo;</span>
                        </a>
                    </li>
                <?php endif; ?>
                
                <!-- Previous Page -->
                <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $currentPage - 1 ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                
                <!-- Page Numbers -->
                <?php
                $startPage = max(1, $currentPage - 2);
                $endPage = min($totalPages, $currentPage + 2);
                
                if ($startPage > 1) {
                    echo '<li class="page-item"><a class="page-link" href="?page=1">1</a></li>';
                    if ($startPage > 2) {
                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                }
                
                for ($i = $startPage; $i <= $endPage; $i++) {
                    $active = $i == $currentPage ? 'active' : '';
                    echo "<li class='page-item $active'><a class='page-link' href='?page=$i'>$i</a></li>";
                }
                
                if ($endPage < $totalPages) {
                    if ($endPage < $totalPages - 1) {
                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                    echo '<li class="page-item"><a class="page-link" href="?page='.$totalPages.'">'.$totalPages.'</a></li>';
                }
                ?>
                
                <!-- Next Page -->
                <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $currentPage + 1 ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
                
                <!-- Last Page -->
                <?php if ($currentPage < $totalPages): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $totalPages ?>" aria-label="Last">
                            <span aria-hidden="true">&raquo;&raquo;</span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
        
        <!-- Items per page selector (optional) -->
        <div class="row justify-content-center mt-3">
            <div class="col-auto">
                <div class="input-group">
                    <span class="input-group-text">Items per page</span>
                    <select class="form-select" id="itemsPerPage" style="max-width: 80px;">
                        <option value="25" selected>25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Items per page selector script -->
    <script>
        document.getElementById('itemsPerPage').addEventListener('change', function() {
            const itemsPerPage = this.value;
            window.location.href = `?page=1&per_page=${itemsPerPage}`;
        });
    </script>
</body>
</html>





















