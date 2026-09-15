<?php
session_start(); // Must be at the very top
require_once('db/connection.php');
require_once('components/responsive_images.php');
 ini_set('display_errors', '0');  // Turn off error display
  ini_set('log_errors', '1');  // Enable error logging
  ini_set('error_log', '/path/to/error.php');  // Specify log file
// Get artists details using prepared statement to prevent SQL injection

$id = $_GET['id'];
$stmt = $connect->prepare("SELECT * FROM artists WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$run = $result->fetch_assoc();

// Helper for Cloudinary/local/placeholder
function getArtistImagePath($img) {
  if (!empty($img)) {
    if (strpos($img, 'http://') === 0 || strpos($img, 'https://') === 0) {
      // Cloudinary URL - use optimization proxy
      return getOptimizedImageUrl($img, 800);
    } else {
      // Local path from database
      return 'uploads/' . $img;
    }
  } else {
    return 'images/placeholder.jpg';
  }
}

if ($run) {
    $id = $run['id'];
    $name = $run['name'];
    $about = $run['about'];
    $category = $run['category'];
    $dob = $run['dob'];
    $image = $run['image'];
    $country = $run['country'];
    $image1 = $run['image1'] ?? '';
    $image2 = $run['image2'] ?? '';
}

// Generate CSRF token if it doesn't exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Handle Add to Cart form submission
if (isset($_POST['cart'])) {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }

    if (empty($_SESSION['user_id'])) {
        // User is not logged in - redirect to login page with error message
        header("Location: ./login-user/login.php?error=Please log in to add items to your cart.");
        $_SESSION['error_message'] = "Please log in to add items to your cart.";
        exit();
    } else {
        // User is logged in - process cart addition
        $user_id = $_SESSION['user_id']; // Assuming you store user_id in session
        
        // Check if item already exists in cart
        $check = $connect->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
        $check->bind_param("ii", $user_id, $id);
        $check->execute();
        
        if($check->get_result()->num_rows > 0) {
            // Update quantity
            $update = $connect->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
            $update->bind_param("ii", $user_id, $id);
            $update->execute();
        } else {
            // Insert new item
            $insert = $connect->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
            $insert->bind_param("ii", $user_id, $id);
            $insert->execute();
        }
        
        // Show success modal
        echo '
        <div class="modal fade" id="lowBalanceModal" tabindex="-1" aria-labelledby="lowBalanceLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header text-white" style="background-image: linear-gradient(to right,red, purple);">
                        <h5 class="modal-title" id="lowBalanceLabel">Operation</h5>
                    </div>
                    <div class="modal-body">
                        Product successfully added to cart✅
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-white border-danger" id="okButton">OK</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                var modalElement = document.getElementById("lowBalanceModal");
                if (modalElement) {
                    var myModal = new bootstrap.Modal(modalElement);
                    myModal.show();

                    document.getElementById("okButton").addEventListener("click", function () {
                        window.location.href = "index"; 
                    });
                }
            });
        </script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($name); ?> -Biography</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="components/mystyles.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/carousel/carousel.thumbs.css"/>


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
<body style="font-family: 'Commissioner';">

  <header>
    <?php include 'components/header.php'; ?>
  </header>

  <?php include 'components/offcanvas_sm.php'; ?>
  <div class="" style="margin-top: -50px;"></div>
  <div class="justify-content-center align-items-center">
    <div class="container-fluid row" style="margin-bottom:0;">
      <div class="col-lg-6 col-md-6 col-sm-12 bg-white">
        <div class="container d-flex justify-content-center align-items-center" style="min-height:350px;">
          <div class="w-100" style="max-width:800px;">
            <div id="carouselExample" class="carousel slide">
              <div class="carousel-inner">
                <div class="carousel-item active p-0" style="height:auto;">
                  <a href="<?php echo getArtistImagePath($image); ?>" data-fancybox="gallery" data-caption="one">
                    <div class="d-block w-100 img-fluid" style="background-image:url('<?php echo getArtistImagePath($image); ?>');background-size:contain;background-repeat:no-repeat;background-position:center;max-height:500px;height:500px;border:none;box-shadow:none;background-color:#fff;"></div>
                  </a>
                </div>
                <?php if (!empty($image1)): ?>
                  <div class='carousel-item p-0' style='height:auto;'>
                    <a href='<?php echo getArtistImagePath($image1); ?>' data-fancybox='gallery' data-caption='two'>
                      <div class="d-block w-100 img-fluid" style="background-image:url('<?php echo getArtistImagePath($image1); ?>');background-size:contain;background-repeat:no-repeat;background-position:center;max-height:500px;height:500px;border:none;box-shadow:none;background-color:#fff;"></div>
                    </a>
                  </div>
                <?php endif; ?>
                <?php if (!empty($image2)): ?>
                  <div class='carousel-item p-0' style='height:auto;'>
                    <a href='<?php echo getArtistImagePath($image2); ?>' data-fancybox='gallery' data-caption='three'>
                      <div class="d-block w-100 img-fluid" style="background-image:url('<?php echo getArtistImagePath($image2); ?>');background-size:contain;background-repeat:no-repeat;background-position:center;max-height:500px;height:500px;border:none;box-shadow:none;background-color:#fff;"></div>
                    </a>
                  </div>
                <?php endif; ?>
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="container col-lg-6 col-md-6 col-sm-12 d-flex" style="min-height:350px;">
        <div class="card border-0 mx-auto my-auto">
          <div class="card-title d-flex justify-content-between align-items-center">

            <span class="h3" style="background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text;"style="background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text;">
              <?php echo htmlspecialchars(ucwords(strtolower($name))); ?>, <?php echo htmlspecialchars($dob); ?>, <?php echo htmlspecialchars($country); ?>.
            </span>
            <button class="btn btn-md border-danger h3 mb-0">Follow</button>
          </div>
          <div class="card-body">
            <?php
              if (!empty($about)) {
                $words = preg_split('/\s+/', $about);
                if (count($words) > 60) {
              $first60 = implode(' ', array_slice($words, 0, 60));
              $rest = implode(' ', array_slice($words, 60));
              ?>
              <p class="card-text" id="artist-about-short"><?php echo nl2br(htmlspecialchars($first60)); ?>... <button class="btn btn-link p-0" id="view-more-btn" style="background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text; text-decoration: underline;">View more</button></p>
              <p class="card-text d-none" id="artist-about-full"><?php echo nl2br(htmlspecialchars($about)); ?> <button class="btn btn-link p-0" id="view-less-btn" style="background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text; text-decoration: underline;">View less</button></p>
              <script>
              document.addEventListener('DOMContentLoaded', function() {
                var viewMoreBtn = document.getElementById('view-more-btn');
                var viewLessBtn = document.getElementById('view-less-btn');
                var aboutShort = document.getElementById('artist-about-short');
                var aboutFull = document.getElementById('artist-about-full');
                if (viewMoreBtn && aboutShort && aboutFull) {
                  viewMoreBtn.addEventListener('click', function() {
                aboutShort.classList.add('d-none');
                aboutFull.classList.remove('d-none');
                  });
                }
                if (viewLessBtn && aboutShort && aboutFull) {
                  viewLessBtn.addEventListener('click', function() {
                aboutFull.classList.add('d-none');
                aboutShort.classList.remove('d-none');
                  });
                }
              });
              </script>
              <?php
                } else {
              echo '<p class="card-text">' . nl2br(htmlspecialchars($about)) . '</p>';
                }
              } else {
                echo '<p class="text-muted">No biography available for this artist.</p>';
              }
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>

 <div class="container-fluid row mt-3">
      <div class="col-lg-8 col-sm-12 col-md-12">
          <h3><span style="background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text;"><?php echo"$name"; echo"'s"?></span> Artworks</h3>
      </div>
      <div class="col-lg-4 text-end">
      </div>
  </div>



 <!--PRODUCT DISPLAY FOR EACH ARTIST-->
 <div class="container-fluid py-4">
    <div class="row">
     <?php 
      // ...existing code above...
      // Fetch products with pagination using prepared statement
  $stmt = $connect->prepare("SELECT * FROM artworks WHERE artist_id=? ORDER BY id DESC");
  $stmt->bind_param("i", $id);
      $stmt->execute();
      $bring = $stmt->get_result();
      if ($bring->num_rows > 0) {
          while ($row = $bring->fetch_assoc()) {
              $prod_id = $row['id'];
              $title = !empty($row['title']) ? htmlspecialchars(ucwords(strtolower($row['title']))) : 'Untitled';
              $description = htmlspecialchars($row['description']);
              $price = number_format($row['price'], 2);
              $stock = $row['stock'];
              $art_year = $row['year'];
              $image = htmlspecialchars($row['image']);
              $artist = !empty($row['artist']) ? htmlspecialchars(ucwords(strtolower($row['artist']))) : '';

        // Use Cloudinary/local/placeholder for artwork images
        $imagePath = '';
        if (!empty($row['image'])) {
          if (strpos($row['image'], 'http://') === 0 || strpos($row['image'], 'https://') === 0) {
            // Cloudinary URL - use optimization proxy
            $imagePath = getOptimizedImageUrl($row['image'], 400);
          } else {
            // Local path from database
            $imagePath = 'uploads/' . $row['image'];
          }
        } else {
          $imagePath = 'images/placeholder.jpg';
        }

        $isSold = $row['is_sold'] ?? 0;
        $soldOverlay = '';
        if ($isSold) {
            $soldOverlay = '<div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); display: flex; align-items: center; justify-content: center;"><span style="color: white; font-weight: bold; font-size: 24px; text-transform: uppercase; letter-spacing: 2px; text-shadow: 2px 2px 4px rgba(0,0,0,0.8);">SOLD</span></div>';
        }

        echo <<<HTML
        <div class="col-sm-3 col-md-4 col-lg-3 mt-4 mb-4">
          <div class="card product-card h-100 border-0">
            <div class="product-image-container" style="position: relative;">
              <a href="product_descriptions?id=$prod_id">
                <div class="product-image" style="width:100%;height:100%;background-image:url('{$imagePath}');background-size:cover;background-position:center;background-repeat:no-repeat;"></div>
              </a>
              $soldOverlay
            </div>
            <div class="card-body">
              <h5 class="card-title">$title, $art_year</h5>
              <p class="text-muted">$artist</p>
              <p class="card-text">$description</p>
            </div>
            <div class="card-footer bg-white border-top-0">
              <div class="d-flex justify-content-end align-items-end">
                <a href="product_descriptions?id=$prod_id" class="btn btn-sm border-danger">View Details</a>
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




























  <footer>
    <?php include 'components/footer.php'; ?>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/carousel/carousel.thumbs.umd.js"></script>
  
  <!-- Add this JavaScript before the closing </body> tag: -->
  <script>
  document.querySelectorAll('.view-more-link').forEach(link => {
      link.addEventListener('click', function(e) {
          e.preventDefault();
          const targetId = this.getAttribute('data-target');
          const fullText = document.getElementById(targetId);
          const shortText = this.previousSibling;
          
          if (fullText.style.display === 'none') {
              fullText.style.display = 'inline';
              shortText.style.display = 'none';
              this.textContent = 'View Less';
          } else {
              fullText.style.display = 'none';
              shortText.style.display = 'inline';
              this.textContent = 'View More';
          }
      });
  });
  </script>

  <script>
    // Initialize Fancybox
    Fancybox.bind('[data-fancybox="gallery"]', {
      // Your custom options
    });

    // Mobile dropdown toggle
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
</body>
</html>