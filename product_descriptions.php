<?php
session_start(); // Must be at the very top
require_once('db/connection.php');
require_once('components/responsive_images.php');

// Error handling configuration
ini_set('display_errors', '0');  // Turn off error display
ini_set('log_errors', '1');  // Enable error logging
ini_set('error_log', '/path/to/error.php');  // Specify log file

// Debug session (remove in production)
echo "<!-- SESSION user_id: " . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'NOT SET') . " -->\n";

// Get product details using prepared statement to prevent SQL injection

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    die("Invalid product ID");
}

// --- Require login before allowing purchase or livechat ---
// (Removed global login check. Now handled in JS for purchase button only)

$stmt = $connect->prepare("SELECT * FROM artworks WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$run = $result->fetch_assoc();

if (!$run) {
    die("Product not found");
}

// Extract product data
$title = !empty($run['title']) ? htmlspecialchars(ucwords(strtolower($run['title']))) : 'Untitled';
$description = nl2br(htmlspecialchars(wordwrap($run['description'], 60, "\n", true)));
$category = htmlspecialchars($run['category']);
$sub_category = htmlspecialchars($run['sub_category']);
$des_category = htmlspecialchars($run['des_category']);
$dimension = htmlspecialchars($run['dimension']);
$price = htmlspecialchars($run['price']);
$stock = htmlspecialchars($run['stock']);
$year = htmlspecialchars($run['year']);
$image = htmlspecialchars($run['image']);
$image1 = htmlspecialchars($run['image1'] ?? '');
$image2 = htmlspecialchars($run['image2'] ?? '');
$is_sold = $run['is_sold'] ?? 0;

/**
 * Resolve artwork image path from DB value.
 *
 * @param string|null $img
 * @return string
 */
function getArtworkImagePath(?string $img): string {
  if (!empty($img)) {
    if (strpos($img, 'http://') === 0 || strpos($img, 'https://') === 0) {
      // Cloudinary URL - use optimization proxy
      return getOptimizedImageUrl($img, 1200);
    } else {
      // Local path from database
      return 'uploads/' . $img;
    }
  } else {
    return 'images/placeholder.jpg';
  }
}
$artist = htmlspecialchars(ucwords(strtolower($run['artist'])));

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
        $_SESSION['error_message'] = "Please log in to add items to your cart.";
        header("Location: ./login-user/login?error=Please log in to add items to your cart.");
        exit();
    }

    // User is logged in - process cart addition
    $user_id = $_SESSION['user_id'];
    $id = $run['id'];
    
    // Check if item already exists in cart
    $check = $connect->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
    $check->bind_param("ii", $user_id, $id);
    $check->execute();
    
    if ($check->get_result()->num_rows > 0) {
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
                    <button type="button" class="btn border-danger border-danger" id="okButton">OK</button>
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
        });
    </script>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="robots" content="noindex, nofollow">
  <!-- Fancybox 5 for image zoom/scroll -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"/>
  <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php include 'components/head.php';?>
  <link rel="icon" href="https://iwalewagallery.com/pics/iwalewa_gallery_of_arts.png" type="image/png">
  <title><?php echo $title; ?> - Artworks</title>

  <!-- CSS Dependencies -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/carousel/carousel.thumbs.css"/>
  
  <!-- Global JS Variables -->
  <script>
    window.productId = <?php echo json_encode($id); ?>;
    window.userId = <?php echo isset($_SESSION['user_id']) ? json_encode($_SESSION['user_id']) : 'null'; ?>;
    window.isLoggedIn = <?php echo json_encode(isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])); ?>;
  </script>
  
  <!-- Add this in the <head> section of product_descriptions.php -->
    <style>

      /* Image preview styling */
.chat-image img {
    max-width: 100%;
    max-height: 200px;
    border-radius: 8px;
    transition: transform 0.2s;
}

.chat-image img:hover {
    transform: scale(1.02);
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

/* File download button styling */
.chat-file .btn {
    margin-top: 5px;
    font-size: 0.8rem;
    padding: 0.25rem 0.5rem;
}

/* Message container */
#chat-messages, #admin-chat-messages {
    padding: 15px;
    overflow-y: auto;
    background: #f8f9fa;
    border-radius: 8px;
}
/* Chat message bubbles */
.chat-message {
    margin-bottom: 1rem;
    max-width: 80%;
    clear: both;
    position: relative;
    padding: 0.75rem 1rem;
    border-radius: 1rem;
    word-wrap: break-word;
    font-size: 0.9rem;
    line-height: 1.4;
    animation: fadeIn 0.3s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* User messages (right side) */
.user-message {
    float: right;
    background-color: #007bff;
    color: white;
    margin-left: 20%;
    border-bottom-right-radius: 0.25rem;
}

/* Agent messages (left side) */
.agent-message {
    float: left;
    background-color: #e9ecef;
    color: #212529;
    margin-right: 20%;
    border-bottom-left-radius: 0.25rem;
}

/* Message metadata */
.message-time {
    display: block;
    font-size: 0.75rem;
    opacity: 0.8;
    margin-top: 0.25rem;
}

.user-message .message-time {
    text-align: right;
    color: rgba(255,255,255,0.8);
}

.agent-message .message-time {
    text-align: left;
    color: #6c757d;
}

/* File attachments */
.chat-image img {
    max-width: 100%;
    max-height: 200px;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: transform 0.2s;
}

.chat-image img:hover {
    transform: scale(1.02);
}

/* Product image: indicate zoom and ensure responsive */
.product-carousel-img {
  cursor: zoom-in;
  max-width: 100%;
  height: auto;
}

.chat-file .btn {
    font-size: 0.8rem;
    padding: 0.25rem 0.5rem;
}

/* Clear floats */
#chat-messages::after {
    content: "";
    display: table;
    clear: both;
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
<body style="font-family: 'Commissioner'; min-height: 100vh; margin: 0;">


  <header>
    <?php include 'components/header.php'; ?>
  </header>

  <?php include 'components/offcanvas_sm.php'; ?>
  <div class="" style="margin-top: -50px;"></div>

  <!-- Main Product Content -->
  <div class="justify-content-center align-items-center" style="background:transparent;padding:0;">
    <div class="container-fluid row" style="margin-bottom:0;">
      <!-- Debug: Show resolved image URLs for Fancybox -->
      <?php
        echo '<!-- Main image path: ' . getArtworkImagePath($image) . ' -->';
        if (!empty($image1)) echo '<!-- Image1 path: ' . getArtworkImagePath($image1) . ' -->';
        if (!empty($image2)) echo '<!-- Image2 path: ' . getArtworkImagePath($image2) . ' -->';
      ?>
      <!-- Product Images -->
      <div class="col-lg-6 col-md-6 col-sm-12 bg-white">
        <div class="container d-flex justify-content-center align-items-center" style="min-height:350px;">
          <div class="w-100" style="max-width:800px;">
            <?php
              // Single image display (Fancybox-enabled). Use placeholder when missing.
              $mainImgPath = getArtworkImagePath($image);
            ?>
            <div class="product-image-wrapper text-center" style="min-height:350px;">
              <a data-fancybox="gallery" href="<?php echo htmlspecialchars($mainImgPath); ?>" aria-label="Open image in lightbox" title="Click to zoom">
                <img class="product-carousel-img img-fluid" src="<?php echo htmlspecialchars($mainImgPath); ?>" alt="<?php echo $title; ?>" loading="lazy" style="max-height:500px;object-fit:contain;background:#fff;display:inline-block;" />
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Product Details -->
      <div class="container col-lg-6 col-md-6 col-sm-12 mt-4">
        <h2 class="fw-bold text-lg-start text-md-start text-sm-center mb-2">
        <div class="container-sm d-flex justify-content-between align-items-center">
          <h2 class="fw-bold text-lg-start text-md-start text-sm-center mb-2">
            <?php echo $title; ?>
            <span class="h6 ms-2"><?php echo $year; ?></span>
          </h2>
          <?php
            // Wishlist logic (similar to artworks.php)
            $userLoggedIn = isset($_SESSION['username']);
            $wishlisted = false;
            $userId = null;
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
          ?>
          <button type="button" class="btn btn-link p-0 wishlist-btn ms-2" data-artwork-id="<?php echo $id; ?>" data-action="<?php echo $wishAction; ?>" title="<?php echo $heartTitle; ?>" onclick="if (!window.isLoggedIn) { window.location.href='login-user/login?redirect=../product_descriptions?id=<?php echo $id; ?>'; return false; }">
            <i class="fa <?php echo $heartClass; ?> fa-heart text-danger fs-2"></i>
          </button>
        </div>
        <h4 class="fw-bold text-lg-start text-md-start text-sm-center" style="padding-left: 10px;">
          <?php echo $artist; ?>
        </h4>
        
        <!-- Share Button Dropdown -->
        <div class="text-start mb-2">
          <div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
            <!-- Share modal content remains the same -->
          </div>
        </div>
        
        <p class="text-break text-lg-start text-md-start text-sm-center" style="font-size: 15px; padding-left: 10px;">
          <?php echo $des_category; ?>.
        </p>
        
        <!-- Dimension conversion -->
        <?php
        $dim = $dimension;
        $cm_str = '';
        if (preg_match('/([\d.]+)\s*[x×]\s*([\d.]+)/i', $dim, $matches)) {
          $w = floatval($matches[1]);
          $h = floatval($matches[2]);
          $wcm = round($w * 2.54, 1);
          $hcm = round($h * 2.54, 1);
          $cm_str = "{$wcm} × {$hcm} cm";
        } else {
          $cm_str = preg_replace_callback('/([\d.]+)/', function($m) {
            return round(floatval($m[1]) * 2.54, 1);
          }, $dim);
          $cm_str = preg_replace('/in\b/i', 'cm', $cm_str);
        }
        ?>
        <p class="fw-bold text-lg-start text-sm-center" style="margin-top: -10px; padding-left: 10px;">
          <?php echo $dimension; ?> <span class="text-muted">(<?php echo $cm_str; ?>)</span>
        </p>
        
        <?php
        // Limit description to 50 words, show 'View more' if longer
        $desc_words = preg_split('/\s+/', strip_tags($run['description']));
        if (count($desc_words) > 50) {
            $first50 = implode(' ', array_slice($desc_words, 0, 50));
            $rest = implode(' ', array_slice($desc_words, 50));
        ?>
        <p class="text-break text-lg-start text-sm-center" id="desc-short" style="padding-left: 10px;">
          <?php echo nl2br(htmlspecialchars($first50)); ?>... <button class="btn btn-link p-0" id="desc-view-more" style="background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text; text-decoration: underline;">View more</button>
        </p>
        <p class="text-break text-lg-start text-sm-center d-none" id="desc-full" style="padding-left: 10px;">
          <?php echo nl2br(htmlspecialchars($run['description'])); ?> <button class="btn btn-link p-0" id="desc-view-less" style="background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text; text-decoration: underline;">View less</button>
        </p>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
          var moreBtn = document.getElementById('desc-view-more');
          var lessBtn = document.getElementById('desc-view-less');
          if (moreBtn && lessBtn) {
            moreBtn.addEventListener('click', function(e) {
              document.getElementById('desc-short').classList.add('d-none');
              document.getElementById('desc-full').classList.remove('d-none');
            });
            lessBtn.addEventListener('click', function(e) {
              document.getElementById('desc-full').classList.add('d-none');
              document.getElementById('desc-short').classList.remove('d-none');
            });
          }
        });
        </script>
        <?php
        } else {
        ?>
        <p class="text-break text-lg-start text-sm-center" style="padding-left: 10px;">
          <?php echo nl2br(htmlspecialchars($run['description'])); ?>
        </p>
        <?php } ?>
        
        <h6 class="fw-bold text-lg-start text-sm-center" style="padding-left: 10px;">Price on Request</h6>         <!-- Action Buttons -->
         <div class="container mt-4 row mx-auto">
        <div class="d-flex flex-row gap-2 align-items-center justify-content-center">
          <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
          <?php if ($is_sold): ?>
          <button type="button" class="btn btn-secondary col-6" disabled>
              <i class="fas fa-ban"></i> SOLD OUT
          </button>
          <?php else: ?>
          <button type="button" class="btn border-danger col-6" id="purchaseButton">
              Purchase
          </button>
          <?php endif; ?>
          
          
          <!-- Share Button - Triggers Share Modal -->
          <button type="button" class="btn border-danger col-6" data-bs-toggle="modal" data-bs-target="#shareModal">
              <i class="fas fa-share-alt"></i> Share
          </button>
        </div>
    </div>

    <!-- Purchase Options Modal -->
    <div class="modal fade" id="purchaseOptionsModal" tabindex="-1" aria-labelledby="purchaseOptionsLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="purchaseOptionsLabel">Choose how to continue</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center">
            <div class="d-flex flex-row gap-3 justify-content-center">
              <div class="d-flex flex-column align-items-center">
                <button type="button" class="btn btn-outline-danger btn-sm rounded-circle d-flex align-items-center justify-content-center" id="continueLiveBtn" style="width:48px;height:48px;">
                  <i class="fas fa-comments"></i>
                </button>
                <span class="small mt-2">Live Chat</span>
                <span class="text-muted small">replies take up to 15 minutes,<br>but we usually respond much faster.</span>
              </div>
              <div class="d-flex flex-column align-items-center">
                <a href="#" id="whatsappBtn" class="btn btn-outline-success btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
                  <i class="fab fa-whatsapp"></i>
                </a>
                <span class="small mt-2">WhatsApp</span>
                <span class="text-muted small">replies almost instantly.</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
       
        <!-- <div class="container mt-4 row mx-auto">
          <form method="POST" class="d-flex flex-row gap-2 align-items-center justify-content-center">
            <button type="button" class="btn btn-dark col-6" id="openChatModal">Purchase</button>
            <button type="button" class="btn btn-outline-dark col-6" id="openShareModal">
              <i class="fas fa-share-alt"></i> Share
            </button>
          </form>
        </div> -->

        <!-- Product Information Accordion -->
        <div class="accordion accordion-flush" id="accordionFlushExample">
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                Shipment & Taxes
              </button>
            </h2>
            <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
              <div class="accordion-body">
                Shipping and taxes vary during final checkout.<br>Just proceed and final invoice with complete order summary will show before payments.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                Be covered with Iwalewa's Guarantee when you checkout with us
              </button>
            </h2>
            <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
              <div class="accordion-body">
                Our guarantee ensures that all products are authentic and as described. If you're not completely satisfied with your purchase, you may return it within 14 days for a full refund.
              </div>
            </div>
          </div>
        </div>

        <!-- Alert Button -->
        <div class="container row mt-4">
          <div class="col-7">Get alert for similar works</div>
          <div class="col-5 text-end">
            <button class="btn border-danger">Create alert</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Product Details Sections -->
  <div class="row container mx-auto my-4">
    <div class="col-lg-6 col-md-6 col-sm-12">
      <div class="card border-0">
        <div class="card-title border-bottom">
          About the work
        </div>
        <div class="card-body">
          <ul class="list-group list-group-flush">
            <li class="list-group-item">Dimension: <?php echo $dimension; ?>(<?php echo $cm_str;?>)</li>
            <li class="list-group-item">Material: <?php echo $category; ?></li>
            <li class="list-group-item">Category: <?php echo $sub_category; ?></li>
            <li class="list-group-item">Signature: Hand signed by artist.</li>
            <li class="list-group-item">Frame: Optional.</Frame></li>
          </ul>
        </div>
     </div>
    </div>
    
    <!-- Artist Information -->
    <div class="col-lg-6 col-md-6 col-sm-12">
      <div class="card border-0">
        <?php
        // Fetch artist details from the database
        $artist_stmt = $connect->prepare("SELECT about, country, dob FROM artists WHERE name = ?");
        $artist_stmt->bind_param("s", $artist);
        $artist_stmt->execute();
        $artist_result = $artist_stmt->get_result();
        if ($artist_row = $artist_result->fetch_assoc()) {
          if (!empty($artist_row['about'])) {
            $about = $artist_row['about'];
            $words = preg_split('/\s+/', $about);
            if (count($words) > 100) {
              $first100 = implode(' ', array_slice($words, 0, 60));
              $rest = implode(' ', array_slice($words, 60));
              ?>
              <div class="card-title border-bottom">
                <?php echo htmlspecialchars(ucwords(strtolower($artist))); ?>, <?php echo htmlspecialchars($artist_row['dob']); ?>, <?php echo htmlspecialchars($artist_row['country']); ?>.    
                <button class="text-end align-content-end justify-content-end btn btn-md border-danger h3">follow</button>
              </div>
              <div class="card-body">
                <p class="card-text" id="artist-about-short"><?php echo nl2br(htmlspecialchars($first100)); ?>... <button class="btn btn-link p-0" id="view-more-btn"  style="background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text; text-decoration: underline;">View more</button></p>
                <p class="card-text d-none" id="artist-about-full"><?php echo nl2br(htmlspecialchars($about)); ?> <button class="btn btn-link p-0" id="view-less-btn"  style="background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text; text-decoration: underline;">View less</button></p>
              </div>
              <?php
            } else {
              echo '<p class="card-text">' . nl2br(htmlspecialchars($about)) . '</p>';
            }
          } else {
            echo '<p class="text-muted">No biography available for this artist.</p>';
          }
        }
        ?>
      </div>
    </div>
  </div>

  <!-- Other Works by Artist -->
  <footer>
    <div class="container my-5">
      <h5 class="fw-bold mb-3">Other works by <?php echo $artist; ?></h5>
      <div class="row" id="other-works-row">
        <?php
        // Fetch other artworks by the same artist, excluding the current one
        $other_stmt = $connect->prepare("SELECT id, title, image, is_sold FROM artworks WHERE artist = ? AND id != ?");
        $other_stmt->bind_param("si", $artist, $id);
        $other_stmt->execute();
        $other_result = $other_stmt->get_result();
        if ($other_result->num_rows > 0) {
          while ($art = $other_result->fetch_assoc()) {
            $otherImg = $art['image'];
            $otherImgPath = getArtworkImagePath($otherImg);
            $otherIsSold = $art['is_sold'] ?? 0;
            $otherSoldOverlay = '';
            if ($otherIsSold) {
                $otherSoldOverlay = '<div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); display: flex; align-items: center; justify-content: center;"><span style="color: white; font-weight: bold; font-size: 18px; text-transform: uppercase; letter-spacing: 2px; text-shadow: 2px 2px 4px rgba(0,0,0,0.8);">SOLD</span></div>';
            }
            echo '<div class="col-6 col-md-3 mb-4 text-center">';
            echo '<a href="product_descriptions?id=' . $art['id'] . '" class="text-decoration-none">';
            // Use div with background-image instead of <img>
            echo '<div class="img-fluid rounded mb-2" style="position: relative; max-height:180px;object-fit:cover;width:100%;height:180px;background-image:url(' . htmlspecialchars(json_encode($otherImgPath), ENT_QUOTES, 'UTF-8') . ');background-size:cover;background-position:center;background-repeat:no-repeat;">' . $otherSoldOverlay . '</div>';
            echo '<div class="fw-semibold small text-dark">' . htmlspecialchars($art['title']) . '</div>';
            echo '</a>';
            echo '</div>';
          }
        } else {
          echo '<div class="col-12 text-muted">No other works by this artist.</div>';
        }
        ?>
      </div>
    </div>
    <?php include 'components/footer.php'; ?>
  </footer>

  <div class="modal fade" id="shareModal" tabindex="-1" aria-labelledby="shareModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="shareModalLabel">Share This Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="container">
                    <div class="row text-center">
                        <!-- Social Sharing Options -->
                        <div class="col-4 mb-3">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('https://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']); ?>" 
                               target="_blank" class="btn btn-outline-danger btn-lg rounded-circle">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <div class="small mt-2">Facebook</div>
                        </div>
                        <div class="col-4 mb-3">
                            <a href="https://twitter.com/intent/tweet?text=Check%20out%20this%20artwork:%20<?php echo urlencode($title); ?>&url=<?php echo urlencode('https://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']); ?>" 
                               target="_blank" class="btn btn-outline-danger btn-lg rounded-circle">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <div class="small mt-2">Twitter</div>
                        </div>
                        <div class="col-4 mb-3">
                            <a href="mailto:?subject=Check%20out%20this%20artwork&body=I%20thought%20you%20might%20like%20this:%20<?php echo urlencode($title); ?>%20-%20<?php echo urlencode('https://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']); ?>" 
                               class="btn btn-outline-danger btn-lg rounded-circle">
                                <i class="fas fa-envelope"></i>
                            </a>
                            <div class="small mt-2">Email</div>
                        </div>
                    </div>
                    
                    <!-- Direct Link Copy -->
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="shareableLink" 
                               value="<?php echo 'https://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']; ?>" readonly>
                        <button class="btn border-danger" type="button" id="copyLinkBtn">
                            <i class="fas fa-copy"></i> Copy
                        </button>
                    </div>
                    
                    <!-- QR Code Section -->
  <div class="d-flex flex-column align-items-center justify-content-center mt-3">
      <div id="qrcode" class="mb-2"></div>
      <small class="text-muted">Scan QR code to view on mobile</small>
  </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn border-danger" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

  <!-- JavaScript Dependencies -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
  
  <!-- Include chat components -->
  <?php include 'livechat/livechat_modal.php'; ?>
<!-- Only one QR code script should exist! -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Re-create QR code every time the share modal is shown
    var shareModal = document.getElementById('shareModal');
    if (shareModal) {
        shareModal.addEventListener('shown.bs.modal', function() {
            setTimeout(function() {
                var qrcodeDiv = document.getElementById('qrcode');
                if (qrcodeDiv) {
                    qrcodeDiv.innerHTML = '';
                    // Use correct QRCode constructor (qrcodejs expects an element or id)
                    if (typeof QRCode !== 'undefined') {
                        new QRCode(qrcodeDiv, {
                            text: window.location.origin + window.location.pathname + window.location.search,
                            width: 128,
                            height: 128,
                            colorDark : "#000000",
                            colorLight : "#ffffff",
                            correctLevel : QRCode.CorrectLevel.H
                        });
                    }
                }
            }, 100);
        });
    }

    // Copy link functionality
    var copyBtn = document.getElementById('copyLinkBtn');
    if (copyBtn) {
        copyBtn.addEventListener('click', function() {
            const copyText = document.getElementById('shareableLink');
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            document.execCommand('copy');
            // Change button text temporarily
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => {
                this.innerHTML = originalText;
            }, 2000);
        });
    }

    // Use event delegation for wishlist button (handles dynamically loaded content and fixes 'this' context)
    document.body.addEventListener('click', function(e) {
      var btn = e.target.closest('.wishlist-btn');
      if (!btn) return;
      e.preventDefault();
      if (!window.isLoggedIn) {
        window.location.href = 'login-user/login?redirect=../product_descriptions?id=' + window.productId;
        return false;
      }
      var artworkId = btn.getAttribute('data-artwork-id');
      var action = btn.getAttribute('data-action');
      fetch('wishlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'artwork_id=' + encodeURIComponent(artworkId) + '&action=' + action
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          var icon = btn.querySelector('i');
          if (action === 'add') {
            icon.classList.add('fa-solid');
            icon.classList.remove('fa-regular');
            btn.setAttribute('data-action', 'remove');
            btn.title = 'Remove from Wishlist';
          } else {
            icon.classList.remove('fa-solid');
            icon.classList.add('fa-regular');
            btn.setAttribute('data-action', 'add');
            btn.title = 'Add to Wishlist';
          }
        } else if (data.error === 'not_logged_in') {
          window.location.href = 'login-user/login?redirect=./product_descriptions?id=' + window.productId;
        }
      });
    });

    // Ensure purchase button checks login before opening chat modal
    var purchaseBtn = document.getElementById('purchaseButton');
    if (purchaseBtn) {
      purchaseBtn.onclick = null;
      purchaseBtn.removeAttribute('onclick');
      // Remove all previous event listeners by replacing the node
      var newBtn = purchaseBtn.cloneNode(true);
      purchaseBtn.parentNode.replaceChild(newBtn, purchaseBtn);
      newBtn.addEventListener('click', function(e) {
        e.preventDefault();
        if (!window.isLoggedIn) {
          // Redirect to login page if not logged in
          window.location.href = 'login-user/login?redirect=../product_descriptions?id=' + window.productId;
          return false;
        }
        var modal = new bootstrap.Modal(document.getElementById('purchaseOptionsModal'));
        modal.show();
      });
    }

    // Continue on live chat
    document.getElementById('continueLiveBtn').addEventListener('click', function() {
      var modal = bootstrap.Modal.getInstance(document.getElementById('purchaseOptionsModal'));
      modal.hide();
      // Show live chat modal ONLY when this button is clicked
      var liveModal = new bootstrap.Modal(document.getElementById('liveChatModal'));
      liveModal.show();
      // Load product info into chat modal if needed
      if (window.productId && window.productData) {
        document.getElementById('chat-product-title').textContent = window.productData.title;
        document.getElementById('chat-product-artist').textContent = window.productData.artist;
        document.getElementById('chat-product-image').src = 'uploads/' + window.productData.image;
      }
    });

    // WhatsApp button
    var whatsappBtn = document.getElementById('whatsappBtn');
     if (whatsappBtn) {
      var phone = '2348063759134'; // Updated to requested WhatsApp number
      var msgRaw = <?php
        $imageUrl = getArtworkImagePath($image);
        if (strpos($imageUrl, 'http') !== 0) {
            $imageUrl = 'https://' . $_SERVER['HTTP_HOST'] . '/' . ltrim($imageUrl, '/');
        }
        $priceText = !empty($price) ? $price : 'Price on request';
        $msg_text = "Hello, I'm interested in \"{$title}\" by {$artist} ({$year}).\n" .
                    "Dimensions: {$dimension}.\n" .
                    "Please let me know availability and shipping options.\n" .
                    "https://{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
        echo json_encode($msg_text);
      ?>;
      var msg = encodeURIComponent(msgRaw);
      whatsappBtn.setAttribute('href', 'https://wa.me/' + phone + '?text=' + msg);
      whatsappBtn.setAttribute('target', '_blank');
    }
});

// (productData is already set in the head)
</script>
  <!-- Include share components -->
  
  <!-- View More/Less Toggle Script -->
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
      
      // Fancybox 5 initialization using explicit validated items and Fancybox.show
      var fancyboxLinks = Array.from(document.querySelectorAll('[data-fancybox="gallery"]'));
      var fancyItems = [];
      fancyboxLinks.forEach(function(link) {
        var href = link.getAttribute('href');
        if (!href || href === '#' || href === '' || href === 'null' || href === 'undefined') {
          console.warn('Skipping invalid Fancybox link:', link);
          return;
        }
        var img = link.querySelector('img');
        var caption = link.getAttribute('title') || (img && img.getAttribute('alt')) || '';
        console.log('Fancybox link href:', href, 'img src:', img ? img.src : null);
        fancyItems.push({ src: href, type: 'image', caption: caption });
      });
      if (fancyItems.length > 0) {
        console.log('Prepared Fancybox items:', fancyItems);
        fancyboxLinks.forEach(function(link) {
          var href = link.getAttribute('href');
          if (!href) return;
          link.addEventListener('click', function(e) {
            e.preventDefault();
            var startIndex = fancyItems.findIndex(function(it){ return it.src === href; });
            if (startIndex < 0) startIndex = 0;
            // Debug: check if image loads
            var testImg = new window.Image();
            testImg.onload = function() {
              console.log('Image loaded for Fancybox:', href);
            };
            testImg.onerror = function() {
              alert('Fancybox image failed to load: ' + href);
            };
            testImg.src = href;
            try {
              Fancybox.show(fancyItems, { startIndex: startIndex });
            } catch (err) {
              console.error('Fancybox.show error:', err);
              try { Fancybox.show(fancyItems); } catch (e2) { console.error('Fancybox fallback show failed:', e2); }
            }
          });
        });
      } else {
        console.warn('No valid Fancybox items found to bind.');
      }
    });
  </script>
</body>
</html>