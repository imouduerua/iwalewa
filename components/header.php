<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
  require_once('db/connection.php');
  if (isset($_SESSION['username'])) {
    $email = $_SESSION['username'];
    $role = $_SESSION['role'];
    $user_id = $_SESSION['user_id'];
  } else {
    $email = "";
    $user_id = null;
  }
  // Get user_id for cart count
  $cart_count = 0;
  $stmt = $connect->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ?");
  $uid = $user_id ? $user_id : 'guest';
  $stmt->bind_param("s", $uid);
  $stmt->execute();
  $stmt->bind_result($cart_count);
  $stmt->fetch();
  $stmt->close();

  // --- Log visit for admin notification, with geolocation ---
  // Robust IP detection
  function getUserIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
      $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
      $ipList = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
      $ip = trim($ipList[0]);
    } else {
      $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    }
    // Convert IPv6 localhost to IPv4 for consistency
    if ($ip === '::1') {
      $ip = '127.0.0.1';
    }
    return $ip;
  }
  $visit_ip = getUserIP();
  $visit_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
  $visit_user_id = $user_id ? $user_id : null;
  $visit_email = $email ? $email : null;
  $visit_country = null;
  $visit_state = null;
  // Avoid logging admin visits (optional: check role)
  if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    // Use ip-api.com for free geolocation (no API key required)
    $geo = @json_decode(file_get_contents("http://ip-api.com/json/" . $visit_ip . "?fields=status,country,regionName"), true);
    if ($geo && $geo['status'] === 'success') {
      $visit_country = $geo['country'] ?? null;
      $visit_state = $geo['regionName'] ?? null;
    }
    $stmt = $connect->prepare("INSERT INTO visits (user_id, email, ip_address, country, state, user_agent) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $visit_user_id, $visit_email, $visit_ip, $visit_country, $visit_state, $visit_agent);
    $stmt->execute();
    $stmt->close();
  }
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
 
  <!-- Css files -->
 <link rel="stylesheet" href="components/mystyles.css">
 <link rel="icon" href="https://iwalewagallery.com/pics/iwalewa_gallery_of_arts.png" type="image/png">
 <style>
   .animate-affiliate-icon {
     display: inline-block;
     animation: affiliate-tilt 2s ease-in-out infinite;
     color: #d63384;
   }
   @keyframes affiliate-tilt {
     0%, 100% { transform: rotate(0deg); }
     25% { transform: rotate(-12deg); }
     50% { transform: rotate(6deg); }
     75% { transform: rotate(-6deg); }
   }
 </style>
</head>
<body>


<!-- Clean, modern, responsive Bootstrap 5 navbar for Iwalewa -->
<nav class="navbar bg-white fixed-top border-bottom border-danger custom-navbar-spacing" style="max-height: 150px;">
  <div class="m-auto container-fluid d-flex justify-content-between align-items-center">
    <!-- Logo (start on sm/md, center on lg) -->
    <a class="navbar-brand m-0 order-1 order-lg-2" href="https://iwalewagallery.com" style="z-index:2;">
      <img src="https://iwalewagallery.com/pics/iwalewa_gallery_of_arts.png" alt="Iwalewa Gallery of Arts" style="width: 50px; height: 50px; display: block; margin: 0 auto;">
    </a>

    <!-- Social Icons (left, only on lg+) -->
    <div class="d-none d-lg-flex align-items-center order-lg-1 me-auto">
      <a href="https://www.youtube.com/@iwalewagalleryofart" target="blank" class="text-dark"><i class="fab fa-youtube p-1"></i></a>
      <a href="https://www.instagram.com/iwalewagalleryofart/" target="blank" class="text-dark"><i class="fab fa-instagram p-1"></i></a>
      <a href="https://x.com/iwalewagallery" target="blank" class="text-dark"><i class="fab fa-x-twitter p-1"></i></a>
      <!-- <a href="https://www.linkedin.com/company/iwalewagalleryofart" target="blank" class="text-dark"><i class="fab fa-linkedin-in p-1"></i></a> -->
      <a href="https://www.facebook.com/iwalewagalleryofarts/" target="blank" class="text-dark"><i class="fab fa-facebook-f p-1"></i></a>
    </div>

    <!-- Icons (right) -->
    <div class="icon-group d-flex align-items-center order-3 ms-auto">
      <?php 
       // Remove session cart count assignment, only use DB count
       if (empty($email)) {
        echo"
      <div class='position-relative'>
       <a href='affiliate' class='me-3' title='Affiliate Programme'><i class='fa fa-bullhorn animate-affiliate-icon'></i></a>
       <a href='cart'><i class='bi bi-cart3'></i></a>
       <a href='login-user/login'><i class='far fa-user'></i></a>
      </div>
        ";
       } else {
        echo"
        <a href='affiliate' class='me-3' title='Affiliate Programme'><i class='fa fa-bullhorn animate-affiliate-icon'></i></a>
        ";
       }
      ?>
    </div>

    <!-- Toggle button (menu) at end on sm/md, hidden on lg+ -->
  <button class="btn d-lg-none order-4 ms-2" type="button" style="background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text; text-decoration: underline;" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNav" aria-controls="offcanvasNav">
      <i class="fas fa-bars fa-lg text-secondary"></i>
    </button>
  </div>
  <!-- Main Navigation -->
  <div class="container justify-content-center">
    <nav class="navbar navbar-expand-lg navbar-light bg-white">
      <div class="collapse navbar-collapse" id="navbarNav" style="margin-left: 20px;">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="https://iwalewagallery.com">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="https://iwalewagallery.com/artists">Artists</a></li>
          <li class="nav-item"><a class="nav-link" href="https://iwalewagallery.com/artworks">Artworks</a></li>
          <!--<li class="nav-item"><a class="nav-link" href="./art-fairs">Fairs & Events</a></li>-->
          <li class="nav-item"><a class="nav-link" href="https://iwalewagallery.com/about">About Us</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#"  data-bs-toggle="dropdown">My Account</a>
            <?php
             if (empty($email)) {
              echo"
             <ul class='dropdown-menu'>
                  <li><a class='dropdown-item' href='https://iwalewagallery.com/login-user/login'>Login</a></li>
                  <li><a class='dropdown-item' href='https://iwalewagallery.com/login-user/login'>Register</a></li>
                </ul>
              ";
             }else {
              echo"
              <ul class='dropdown-menu'>
                  <li><a class='dropdown-item' href='https://iwalewagallery.com/login-user/logout'>Logout</a></li>
                  <li><a class='dropdown-item' href='/dashboard'>Dashboard</a></li>
                </ul>
              ";
             }
            ?>
          </li>
        </ul>
      </div>
    </nav>
  </div>
</nav>

<!-- Spacer to prevent content from being hidden behind fixed header -->
<style>
  @media (min-width: 992px) {
    .header-spacer { height: 220px; }
  }
  @media (max-width: 991.98px) {
    .header-spacer { height: 150px; }
  }
</style>
<div class="header-spacer"></div>

<?php include_once(__DIR__.'/cookie_consent.php'); ?>

<?php include_once(__DIR__.'/affiliate_tracker.php'); ?>

<script src="components/myScript.js"></script>
 
</body>
</html>
