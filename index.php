<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="google-site-verification" content="gsqav8GF6ILmquaZPa-rOKLjOE2fxI0udcMO4aTiw_0" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php include 'components/head.php';?>
  <link rel="icon" href="https://iwalewagallery.com/pics/iwalewa_gallery_of_arts.png" type="image/png">
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ArtGallery",
  "name": "Iwalewa Gallery of Arts",
  "url": "https://iwalewagallery.com",
  "image": "https://iwalewagallery.com/pics/0.png",
  "description": "Nigeria's premium destination for contemporary African art. Discover exhibitions, local artists, and cultural events in a beautifully curated designed space- Visit Iwalewa Gallery of Arts in Lekki, Lagos today.",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "29A Chris Madueke Street, Lekki Phase One",
    "addressLocality": "Lagos",
    "addressCountry": "NG"
  },
  "openingHours": "Mo-Sa 10:00-18:00",
  "telephone": "+234-8098394948",
  "founder": {
    "@type": "Person",
    "name": "Femi Williams"
  }
}
</script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/carousel/carousel.thumbs.css"/>
  
 <!-- Css files -->
  <link rel="stylesheet" href="components/mystyles.css">
  <link rel="stylesheet" href="components/carousel-fullscreen.css">
  <link rel="stylesheet" href="components/navbar-sm-md-spacing.css">
  <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-6S3D1CSQEV"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-6S3D1CSQEV');
</script>
</head>
<?php
session_start();
// Update last_active for logged-in user
if (isset($_SESSION['user_id'])) {
    require_once 'db/connection.php';
    $uid = $_SESSION['user_id'];
    $connect->query("UPDATE users SET last_active = NOW() WHERE id = " . intval($uid));
}
?>
<body class="container-fluid" style="font-family: 'Commissioner';">
  <header>
   <!--HEADER TAG-->
   <?php include 'components/scam_notice.php';?>
   <?php include 'components/header.php';?>
  </header>

<!--OFFCANVAS MENU-->
<?php include 'components/offcanvas_sm.php';?>
<!--CAROUSEL MENU-->
<?php include 'components/carousel.php';?>

<!-- Main content visible on all screen sizes -->
<div class="mt-4">
  <div class="row">
    <div class="col-8">
      <h5 style="background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text;"><b>Custodians picks</b></h5>
      <p class="text-secondary h4" style="font-size: 20px;">The best here and none elsewhere</p>
    </div>
    <div class="col-4 text-end mt-2">
      <a href="artworks" class="text-dark" style="font-size: 18px; background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text; text-decoration: underline;">View More &gt;</a>
    </div>
  </div>




<div class="container-fluid table-responsive">
  <table class="table table-borderless  w-100">
    <tr>
      <?php
        require_once 'db/connection.php';
        // Fetch top 6 best products (e.g., by popularity, rating, or recentness)
        $stmt = $connect->prepare("SELECT id, title, image, description, year, artist FROM artworks ORDER BY id ASC LIMIT 6");
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
      while ($art = $result->fetch_assoc()) {
        $art_id = $art['id'];
        $art_title = !empty($art['title']) ? ucwords(strtolower($art['title'])) : 'Untitled';
        $art_image = $art['image'];
        $art_year = $art['year'];
        $art_artist = $art['artist'];
        $art_desc = mb_strimwidth($art['description'], 0, 80, '...');
        echo '<td class="align-top">';
        echo '<div class="card border-0" style="width: 250px; height: 100%;">';
        echo '<a href="product_descriptions?id=' . $art_id . '">';
        $showedImage = false;
        if (!empty($art_image)) {
          if (strpos($art_image, 'http://') === 0 || strpos($art_image, 'https://') === 0) {
            // Cloudinary URL - use optimization proxy
            $optimizedUrl = getOptimizedImageUrl($art_image, 500);
            echo '<div style="background-image: url(\'' . htmlspecialchars($optimizedUrl) . '\'); background-size: cover; background-repeat: no-repeat; background-position: center; min-height:200px; width:100%; background-attachment: local;"></div></a>';
          } else {
            // Local path from database
            echo '<div style="background-image: url(\'uploads/' . htmlspecialchars($art_image) . '\'); background-size: cover; background-repeat: no-repeat; background-position: center; min-height:200px; width:100%; background-attachment: local;"></div></a>';
          }
          $showedImage = true;
        }
        if (!$showedImage) {
          echo '<div style="background:#eee;min-height:200px;width:100%;display:flex;align-items:center;justify-content:center;">No Image</div>';
        }
        echo '<div class="card-body p-2">';
        echo '<p class="fw-bold text-dark mb-1" style="font-size:1.05rem;">' . htmlspecialchars($art_title) .',' ;
        if (!empty($art_year)) {
          echo '<span class="text-secondary" style="font-size:0.95rem;"> ' . htmlspecialchars($art_year) . '</span></p>';
        }
        echo '</h5>';
        if (!empty($art_artist)) {
          echo '<div class="text-muted mb-2" style="font-size:0.95rem; margin-top: -8px">' . htmlspecialchars(ucwords(strtolower($art_artist))) . '</div>';
        }
        echo '<p class="card-text text-break" style="font-size:0.95rem;">' . htmlspecialchars($art_desc) . '</p>';
        echo '</div></div></td>';
      }
        } else {
          echo '<td class="text-muted">No products found.</td>';
        }
      ?>
    </tr>
  </table>
</div>
</div>





<div class="mt-4">
  <div class="row mx-auto">
    <div class="col-8">
      <h4 style="font-size: 20px; background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text;"><b>Trending Artist on </b><br><img style="width: 100px; height: 20px" src="pics/1.png"></h4>
    </div>
    <div class="col-4 text-end mt-2">
      <a href="artists" class="text-dark" style="font-size: 18px; background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text; text-decoration: underline;">View More &gt;</a>
    </div>
  </div>

 <div class="container-fluid table-responsive">
  <table class="table table-borderless  w-100">
    <tr>
      <?php
        require_once 'db/connection.php';
        // Select 4 random artists, but keep the same 4 for the entire month
        $year = date('Y');
        $month = date('m');
        $seed = intval($year . $month); // e.g. 202507
        $artists = [];
  $result = $connect->query("SELECT id, name, image, country, dob FROM artists WHERE image IS NOT NULL AND image != ''");
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $artists[] = $row;
            }
            // Deterministically shuffle using the monthly seed
            mt_srand($seed);
            for ($i = count($artists) - 1; $i > 0; $i--) {
                $j = mt_rand(0, $i);
                $tmp = $artists[$i];
                $artists[$i] = $artists[$j];
                $artists[$j] = $tmp;
            }
      $selected = array_slice($artists, 0, 8); // get a few more in case some have missing files
      $shown = 0;
      foreach ($selected as $art) {
        $art_id = $art['id'];
        $art_name = $art['name'];
        $art_image = $art['image'];
        $art_country = $art['country'];
        $art_dob = $art['dob'];
        // Robust image logic: Cloudinary, local, or placeholder
        $img_url = '';
        if (!empty($art_image)) {
          if (strpos($art_image, 'http://') === 0 || strpos($art_image, 'https://') === 0) {
            // Cloudinary URL - use optimization proxy
            $img_url = getOptimizedImageUrl($art_image, 600);
          } else {
            // Local path from database
            $img_url = 'uploads/' . $art_image;
          }
        } else {
          $img_url = 'images/placeholder.jpg';
        }
        // Check if artist has at least 2 artworks (case-insensitive match)
        $artwork_count = 0;
        $artwork_stmt = $connect->prepare("SELECT COUNT(*) FROM artworks WHERE LOWER(artist) = LOWER(?)");
        $artwork_stmt->bind_param("s", $art_name);
        $artwork_stmt->execute();
        $artwork_stmt->bind_result($artwork_count);
        $artwork_stmt->fetch();
        $artwork_stmt->close();
        if ($artwork_count < 2) {
          continue;
        }
        echo '<td class="align-top">';
        echo '<div class="card border-0" style="width: 400px; height: 100%;">';
        echo '<a href="artist_description?id=' . $art_id . '">';
        echo '<div style="background-image: url(\'' . htmlspecialchars($img_url) . '\'); background-size: cover; background-repeat: no-repeat; background-position: center; min-height:300px; width:100%;"></div></a>';
        echo '<div class="card-body p-2">';
        echo '<h5 class="card-title text-capitalize" style="font-size:1rem; display:flex; align-items:center; gap:8px;">' . htmlspecialchars(ucfirst(strtolower($art_name))) .',';
        if (!empty($art_dob)) {
          echo '<span class="text-secondary" style="font-size:0.95rem;"> ' . htmlspecialchars($art_dob) . '</span>';
        }
        echo '</h5>';
        echo '</div></div></td>';
        $shown++;
        if ($shown >= 4) break;
      }
        } else {
            echo '<td class="text-muted">No products found.</td>';
        }
      ?>
    </tr>
  </table>
</div>
</div>




<!-- Instagram Dynamic Carousel (loads from JSON) -->
<div class="container my-4">
  <h4 class="mb-3" style="background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text;">Latest from our Instagram</h4>
  <?php
    $carousel_json = __DIR__ . '/carousel_instagram.json';
    $carousel_items = [];
    if (file_exists($carousel_json)) {
      $carousel_items = json_decode(file_get_contents($carousel_json), true) ?: [];
    }
    $carousel_items = array_slice($carousel_items, 0, 5); // Only show up to 5
    if (count($carousel_items) > 0):
  ?>
  <style>
    .carousel-preview-hover:hover {
      box-shadow: 0 0 0 4px #a14be7, 0 2px 16px rgba(0,0,0,0.15);
      transform: scale(1.04);
      transition: box-shadow 0.2s, transform 0.2s;
      z-index: 2;
      position: relative;
    }
    .carousel-preview-hover {
      transition: box-shadow 0.2s, transform 0.2s;
      border-radius: 8px;
    }
  </style>
  <div id="instagramCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000" style="max-width:900px; margin:auto;">
    <div class="carousel-inner">
      <?php foreach ($carousel_items as $idx => $item): ?>
        <div class="carousel-item<?= $idx === 0 ? ' active' : '' ?>">
          <a href="<?= htmlspecialchars($item['link']) ?>" target="_blank">
            <?php
              $img = $item['img'];
              $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
              if (in_array($ext, ['mp4','webm','mov'])) {
                echo '<video src="' . htmlspecialchars($img) . '" class="d-block w-100 carousel-preview-hover" style="height:400px;object-fit:cover;" controls muted autoplay loop></video>';
              } else {
                echo '<img src="' . htmlspecialchars($img) . '" class="d-block w-100 carousel-preview-hover" alt="' . htmlspecialchars($item['alt'] ?? 'Instagram post') . '" style="height:400px; object-fit:cover;">';
              }
            ?>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="carousel-indicators">
      <?php foreach ($carousel_items as $idx => $item): ?>
        <button type="button" data-bs-target="#instagramCarousel" data-bs-slide-to="<?= $idx ?>"<?= $idx === 0 ? ' class="active" aria-current="true"' : '' ?> aria-label="Slide <?= $idx+1 ?>"></button>
      <?php endforeach; ?>
    </div>
  </div>
  <?php else: ?>
    <div class="alert alert-warning">No Instagram posts set. Please add slides in admin.</div>
  <?php endif; ?>
</div>








<style>
    .feature-box {
      padding: 40px 20px;
      color: #fefefe;
      text-align: center;
      height: 100%;
    }
    .bg {
      background-image: linear-gradient(to right, #e31414, #89374a, #4f1322);
    }
    .feature-icon {
      font-size: 48px;
      margin-bottom: 20px;
    }
    .feature-text {
      font-size: 20px;
      font-weight: 500;
    }
  </style>

<div class="container-fluid mt-4">
  <div class="row text-white bg">
    <div class="col-4  d-flex align-items-center justify-content-center">
      <div class="feature-box">
        <svg xmlns="http://www.w3.org/2000/svg" width="90" height="90" fill="currentColor" class="bi bi-truck" viewBox="0 0 16 16">
          <path d="M0 3.5A1.5 1.5 0 0 1 1.5 2h9A1.5 1.5 0 0 1 12 3.5V5h1.02a1.5 1.5 0 0 1 1.17.563l1.481 1.85a1.5 1.5 0 0 1 .329.938V10.5a1.5 1.5 0 0 1-1.5 1.5H14a2 2 0 1 1-4 0H5a2 2 0 1 1-3.998-.085A1.5 1.5 0 0 1 0 10.5zm1.294 7.456A2 2 0 0 1 4.732 11h5.536a2 2 0 0 1 .732-.732V3.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5v7a.5.5 0 0 0 .294.456M12 10a2 2 0 0 1 1.732 1h.768a.5.5 0 0 0 .5-.5V8.35a.5.5 0 0 0-.11-.312l-1.48-1.85A.5.5 0 0 0 13.02 6H12zm-9 1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m9 0a1 1 0 1 0 0 2 1 1 0 0 0 0-2"/>
        </svg>
        <div class="feature-text">Free<br>Shipping</div>
      </div>
    </div>
    <div class="col-4 d-flex align-items-center justify-content-center">
      <div class="feature-box">
        <svg xmlns="http://www.w3.org/2000/svg" width="90" height="90" fill="currentColor" class="bi bi-gift" viewBox="0 0 16 16">
          <path d="M3 2.5a2.5 2.5 0 0 1 5 0 2.5 2.5 0 0 1 5 0v.006c0 .07 0 .27-.038.494H15a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1v7.5a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 1 14.5V7a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h2.038A3 3 0 0 1 3 2.506zm1.068.5H7v-.5a1.5 1.5 0 1 0-3 0c0 .085.002.274.045.43zM9 3h2.932l.023-.07c.043-.156.045-.345.045-.43a1.5 1.5 0 0 0-3 0zM1 4v2h6V4zm8 0v2h6V4zm5 3H9v8h4.5a.5.5 0 0 0 .5-.5zm-7 8V7H2v7.5a.5.5 0 0 0 .5.5z"/>
        </svg>
        <div class="feature-text">Special<br>Discounts</div>
      </div>
    </div>
    <div class="col-4 d-flex align-items-center justify-content-center">
      <div class="feature-box">
        <svg xmlns="http://www.w3.org/2000/svg" width="90" height="90" fill="currentColor" class="bi bi-lock" viewBox="0 0 16 16">
          <path fill-rule="evenodd" d="M8 0a4 4 0 0 1 4 4v2.05a2.5 2.5 0 0 1 2 2.45v5a2.5 2.5 0 0 1-2.5 2.5h-7A2.5 2.5 0 0 1 2 13.5v-5a2.5 2.5 0 0 1 2-2.45V4a4 4 0 0 1 4-4M4.5 7A1.5 1.5 0 0 0 3 8.5v5A1.5 1.5 0 0 0 4.5 15h7a1.5 1.5 0 0 0 1.5-1.5v-5A1.5 1.5 0 0 0 11.5 7zM8 1a3 3 0 0 0-3 3v2h6V4a3 3 0 0 0-3-3"/>
        </svg>
        <div class="feature-text">Safe And<br>Secure Payments</div>
      </div>
    </div>
  </div>
</div>



<footer>
  <!--FOOTER TAG-->
<?php include 'components/footer.php';?>
</footer>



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

</script>
<script type="text/javascript">
  const D= new Date(); document.getElementById("demo").innerHTML=
  D.getFullYear();
</script>
</body>
</html>



