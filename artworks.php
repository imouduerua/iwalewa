<?php
  require_once 'db/connection.php';
  require_once 'components/responsive_images.php';
  // Only show wishlist for logged-in users
  session_start();
  $userLoggedIn = isset($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Artworks</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <?php include 'components/head.php';?>
  <link rel="icon" href="https://iwalewagallery.com/pics/iwalewa_gallery_of_arts.png" type="image/png">


    <!-- Google fonts -->
 <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">


 <!-- Css files -->
<link rel="stylesheet" href="/components/mystyles.css">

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
        .pagination .page-link {
            color: red !important;
        }
    </style>

<?php

// Pagination configuration
$itemsPerPage = 24;
$currentPage = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

// Fetch current USD to NGN exchange rate from exchangerate.host
$exchangeRate = 1500; // fallback
$rateApi = @file_get_contents('https://api.exchangerate.host/latest?base=USD&symbols=NGN');
if ($rateApi !== false) {
    $rateData = json_decode($rateApi, true);
    if (isset($rateData['rates']['NGN'])) {
        $exchangeRate = (float)$rateData['rates']['NGN'];
    }
}

$offset = 0;
// Handle subcategory filtering
$selectedSubcategory = isset($_GET['sub_category']) ? trim($_GET['sub_category']) : '';

// Determine totalItems for pagination (respecting any subcategory filter)
if ($selectedSubcategory) {
  // Use escaped query for counting too, for consistency
  $esc = $connect->real_escape_string($selectedSubcategory);
  $countRes = $connect->query("SELECT COUNT(*) as total FROM artworks WHERE sub_category = '" . $esc . "'");
  if ($countRes) {
    $totalItems = $countRes->fetch_assoc()['total'];
  } else {
    $totalItems = 0;
  }
} else {
  // Use cache if available
  $cacheFile = 'cache/product_count.cache';
  if (file_exists($cacheFile) && time() - filemtime($cacheFile) < 3600) {
    $totalItems = (int)file_get_contents($cacheFile);
  } else {
    $countResult = mysqli_query($connect, "SELECT COUNT(*) as total FROM artworks");
    $totalItems = mysqli_fetch_assoc($countResult)['total'];
    @file_put_contents($cacheFile, $totalItems);
  }
}

// Recalculate pagination bounds now that we know totalItems for the filter
$totalPages = ceil($totalItems / $itemsPerPage);
$currentPage = min(max(1, $currentPage), max(1, $totalPages)); // Ensure page is within bounds
$offset = max(0, ($currentPage - 1) * $itemsPerPage);

// Build query with optional subcategory filter
if ($selectedSubcategory) {
  // Use an escaped direct query for the filtered path to avoid prepared LIMIT binding issues
  $esc = $connect->real_escape_string($selectedSubcategory);
  $sql = "SELECT * FROM artworks WHERE sub_category = '" . $esc . "' ORDER BY id DESC LIMIT " . intval($itemsPerPage) . " OFFSET " . intval($offset);
  $bring = $connect->query($sql);
} else {
  $stmt = $connect->prepare("SELECT * FROM artworks ORDER BY id DESC LIMIT ? OFFSET ?");
  $stmt->bind_param("ii", $itemsPerPage, $offset);
  $stmt->execute();
  $bring = $stmt->get_result();
}
?>


</head>
<body style="font-family: 'Commissioner', sans-serif;">

<header>
   <!--HEADER TAG-->
   <?php include 'components/header.php';?>
  </header>

<!--OFFCANVAS MENU-->
<?php include 'components/offcanvas_sm.php';?>

<!--SPACING-->
<!-- <div class="d-sm-block d-md-none" style="margin-top: 120px;"></div> -->

<div class="container-fluid row" style="margin-top: -50px;">
  <!-- <style>
    @media (min-width: 768px) and (max-width: 991px) {
      .mt-md-200 {
        margin-top: 100px !important;
      }
      .mt-md-200 {
        margin-top: 150px !important;
      }
    }
  </style> -->
  <div class="col-lg-8 col-sm-12 col-md-12">
    <h3>Arts, Products, collectibles</h3>
  </div>
  <div class="col-lg-4 text-end">
  </div>
</div>


<div class="d-none d-md-block container-fluid border-bottom ">
  <div class="row">
    <div class="col-4">
      <div class="row">
        <div class="col-6">
          <a href="" style=" text-decoration: none;">
            <div style="background-image: url(pics/download2.png); background-size: 100% 100%; background-repeat: no-repeat; background-position: center; min-height:200px; min-width: 100%;"></div>
            <p class="text-dark">Comtemporary Art</p>
          </a>
        </div>
        <div class="col-6">
          <a href="" style=" text-decoration: none;">
            <div style="background-image: url(pics/download3.png); background-size: 100% 100%; background-repeat: no-repeat; background-position: center; min-height:200px; min-width: 100%;"></div>
            <p class="text-dark">Street Art</p>
          </a>
        </div>
      </div>
    </div>
    <div class="col-4">
      <div class="row">
        <div class="col-6">
          <a href="" style=" text-decoration: none;">
            <div style="background-image: url(pics/download4.png); background-size: 100% 100%; background-repeat: no-repeat; background-position: center; min-height:200px; min-width: 100%;"></div>
            <p class="text-dark">Photography</p>
          </a>
        </div>
        <div class="col-6">
          <a href="" style=" text-decoration: none;">
            <div style="background-image: url(pics/download5.png); background-size: 100% 100%; background-repeat: no-repeat; background-position: center; min-height:200px; min-width: 100%;"></div>
            <p class="text-dark">Emerging Art</p>
          </a>
        </div>
      </div>
    </div>
    <div class="col-4">
      <div class="row">
        <div class="col-6">
          <a href="" style=" text-decoration: none;">
            <div style="background-image: url(pics/download6.png); background-size: 100% 100%; background-repeat: no-repeat; background-position: center; min-height:200px; min-width: 100%;"></div>
            <p class="text-dark">20th-Art</p>
          </a>
        </div>
        <div class="col-6">
          <a href="" style=" text-decoration: none;">
            <div style="background-image: url(pics/art3.jpg); background-size: 100% 100%; background-repeat: no-repeat; background-position: center; min-height:200px; min-width: 100%;"></div>
            <p class="text-dark">Painting</p>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>


<!--FILTER SELECTION-->


<div class="container-fluid row" style="margin-top: -20px;">
  <div class="col-6 my-4">

  <!--OFFCANVAS PRODUCTS MENU-->
  <?php include 'components/offcanvas_products.php';?>

  </div>


  <div class="col-6 p-4 text-end">
    <button class="btn dropdown-toggle mx-1 my-1 bg-white text-dark " type="link" id="scrollableDropdown" data-bs-toggle="dropdown" aria-expanded="false">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-down-up" viewBox="0 0 16 16">
      <path fill-rule="evenodd" d="M11.5 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L11 2.707V14.5a.5.5 0 0 0 .5.5m-7-14a.5.5 0 0 1 .5.5v11.793l3.146-3.147a.5.5 0 0 1 .708.708l-4 4a.5.5 0 0 1-.708 0l-4-4a.5.5 0 0 1 .708-.708L4 13.293V1.5a.5.5 0 0 1 .5-.5"/>
    </svg> sort
    <ul class="dropdown-menu" aria-labelledby="scrollableDropdown" style="max-height: 300px; overflow-y: auto;">
      <li><a class="dropdown-item" href="#" onclick="window.location.href='?page=1'; return false;">All Paintings</a></li>
      <li><hr class="dropdown-divider"></li>
      <li><a class="dropdown-item" href="#" onclick="window.location.href='?sub_category=Oil+paintings&page=1'; return false;">Oil paintings</a></li>
      <li><a class="dropdown-item" href="#" onclick="window.location.href='?sub_category=Acrylic+Paintings&page=1'; return false;">Acrylic Paintings</a></li>
      <li><a class="dropdown-item" href="#" onclick="window.location.href='?sub_category=Pastel+paint+paintings&page=1'; return false;">Pastel paint paintings</a></li>
      <li><a class="dropdown-item" href="#" onclick="window.location.href='?sub_category=Water-color+paintings&page=1'; return false;">Water-color paintings</a></li>
      <li><a class="dropdown-item" href="#" onclick="window.location.href='?sub_category=Mixed-media+paintings&page=1'; return false;">Mixed-media paintings</a></li>
      <li><a class="dropdown-item" href="#" onclick="window.location.href='?sub_category=Charcoal+paintings&page=1'; return false;">Charcoal paintings</a></li>
      <li><a class="dropdown-item" href="#" onclick="window.location.href='?sub_category=Wooden-panels+paintings&page=1'; return false;">Wooden-panels paintings</a></li>
      <li><a class="dropdown-item" href="#" onclick="window.location.href='?sub_category=Threading&page=1'; return false;">Threading</a></li>
      <li><a class="dropdown-item" href="#" onclick="window.location.href='?sub_category=Etching&page=1'; return false;">Etching</a></li>
    </ul>
  </div>
</div>

  <!--NAIN PRODUCTS TAG-->
 <div class="container-fluid">
    <div class="row" id="artworks-list">
        <?php
        if ($bring->num_rows > 0) {
            while ($row = $bring->fetch_assoc()) {
                $id = $row['id'];
                $title = htmlspecialchars(ucwords(strtolower($row['title'])));
                // Limit description to 30 words
                $fullDescription = htmlspecialchars($row['description']);
                $words = preg_split('/\s+/', $fullDescription);
                if (count($words) > 30) {
                    $description = implode(' ', array_slice($words, 0, 30)) . '...';
                } else {
                    $description = $fullDescription;
                }
                $price = number_format($row['price'], 2);
                $naira = number_format($row['price'] * $exchangeRate, 2);
                $year = $row['year'];
                $image = $row['image'];
                $artist = htmlspecialchars(ucwords(strtolower($row['artist'])));
                $imagePath = '';
                if (!empty($image)) {
                  if (strpos($image, 'http://') === 0 || strpos($image, 'https://') === 0) {
                    // Cloudinary URL - use optimization proxy
                    $imagePath = getOptimizedImageUrl($image, 400);
                  } else {
                    // Local path from database
                    $imagePath = 'uploads/' . $image;
                  }
                } else {
                  $imagePath = 'images/placeholder.jpg';
                }
                $wishlisted = false;
                if ($userLoggedIn) {
                    $userEmail = $_SESSION['username'];
                    $userRes = $connect->prepare('SELECT id FROM users WHERE email = ?');
                    $userRes->bind_param('s', $userEmail);
                    $userRes->execute();
                    $userRes->bind_result($userId);
                    $userRes->fetch();
                    $userRes->close();
                    if ($userId) {
                        $wishStmt = $connect->prepare('SELECT 1 FROM wishlist WHERE user_id = ? AND artwork_id = ?');
                        $wishStmt->bind_param('ii', $userId, $id);
                        $wishStmt->execute();
                        $wishStmt->store_result();
                        $wishlisted = $wishStmt->num_rows > 0;
                        $wishStmt->close();
                    }
                }
                $heartClass = $wishlisted ? 'fa-solid' : 'fa-regular';
                $heartTitle = $wishlisted ? 'Remove from Wishlist' : 'Add to Wishlist';
                $wishAction = $wishlisted ? 'remove' : 'add';
                $isSold = $row['is_sold'] ?? 0;
                $soldOverlay = '';
                if ($isSold) {
                    $soldOverlay = '<div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); display: flex; align-items: center; justify-content: center;"><span style="color: white; font-weight: bold; font-size: 24px; text-transform: uppercase; letter-spacing: 2px; text-shadow: 2px 2px 4px rgba(0,0,0,0.8);">SOLD</span></div>';
                }
        echo <<<HTML
  <div class="col-sm-6 col-md-4 col-lg-3 mt-4 mb-4">
    <div class="card product-card h-100 border-0">
      <div class="product-image-container" style="position: relative;">
        <a href="product_descriptions?id=$id">
          <div class="product-image" style="width:100%;height:100%;background-image:url('$imagePath');background-size:cover;background-position:center;background-repeat:no-repeat;"></div>
        </a>
        $soldOverlay
      </div>
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <h6 class="card-title mb-0">$title <span class="h6">$year</span></h6>
          <button type="button" class="btn btn-link p-0 wishlist-btn ms-2" data-artwork-id="$id" data-action="$wishAction" title="$heartTitle" onclick="if (!window.userLoggedIn) { window.location.href='login-user/login.php?redirect=artworks.php'; return false; }">
            <i class="fa $heartClass fa-heart text-danger fs-5"></i>
          </button>
        </div>
        <p class="text-muted mb-0 mt-2">$artist</p>
        <div class="d-flex flex-wrap align-items-end" style="gap: 0.5rem;">
          <p class="card-text mb-0 flex-grow-1" style="margin-bottom: 0;">
          $description <a href="product_descriptions?id=$id" class="text-primary text-decoration-underline" style="background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text; text-decoration: underline;">View more</a>
          </p>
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
    <nav aria-label="Page navigation" id="search-pagination">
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
    </div>
    <!-- Items per page selector script -->
   


<footer>
  <!--FOOTER TAG-->
<?php include 'components/footer.php';?>
</footer>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

 <script>
        document.getElementById('itemsPerPage').addEventListener('change', function() {
            const itemsPerPage = this.value;
            window.location.href = `?page=1&per_page=${itemsPerPage}`;
        });
    </script>


<script>
  // Enable mobile click toggle for dropdowns
  document.addEventListener('DOMContentLoaded', function () {
    const dropdowns = document.querySelectorAll('.nav-item.dropdown');

    dropdowns.forEach(dropdown => {
      const toggleLink = dropdown.querySelector('.dropdown-toggle');

      toggleLink.addEventListener('click', function (e) {
        const isMobile = window.innerWidth < 992;
        if (isMobile) {
          e.preventDefault();
          const dropdownMenu = dropdown.querySelector('.dropdown-menu');
          dropdownMenu.classList.toggle('show');
        }
      });

      // Close the dropdown if clicked outside
      document.addEventListener('click', function (e) {
        if (!dropdown.contains(e.target)) {
          const menu = dropdown.querySelector('.dropdown-menu');
          menu.classList.remove('show');
        }
      });
    });
  });
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize offcanvas
    const offcanvas = new bootstrap.Offcanvas(document.getElementById('offcanvasWithBothOptions'));
    
    // Initialize accordion
    const accordion = new bootstrap.Collapse(document.getElementById('collapseOne'), {
        toggle: false
    });
    
    // Close all other accordion items when one opens
    document.querySelectorAll('.accordion-button').forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-bs-target');
            const targetCollapse = document.querySelector(targetId);
            const bsCollapse = new bootstrap.Collapse(targetCollapse, {
                toggle: true
            });
        });
    });
});
</script>

  <script type="text/javascript">
    const D= new Date();
    document.getElementById("demo").innerHTML= D.getFullYear();
  </script>

<script>
window.userLoggedIn = <?php echo $userLoggedIn ? 'true' : 'false'; ?>;
document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.wishlist-btn').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      if (!window.userLoggedIn) {
        window.location.href = 'login-user/login?redirect=../artworks';
        return false;
      }
      var artworkId = this.getAttribute('data-artwork-id');
      var action = this.getAttribute('data-action');
      fetch('wishlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'artwork_id=' + encodeURIComponent(artworkId) + '&action=' + action
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          var icon = this.querySelector('i');
          if (action === 'add') {
            icon.classList.add('fa-solid');
            icon.classList.remove('fa-regular');
            this.setAttribute('data-action', 'remove');
            this.title = 'Remove from Wishlist';
          } else {
            icon.classList.remove('fa-solid');
            icon.classList.add('fa-regular');
            this.setAttribute('data-action', 'add');
            this.title = 'Add to Wishlist';
          }
        } else if (data.error === 'not_logged_in') {
          window.location.href = 'login-user/login?redirect=../artworks';
        }
      });
    });
  });
});
</script>
</div>
</body>
</html>