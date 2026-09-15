<!-- Offcanvas Menu -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNav" aria-labelledby="offcanvasNavLabel">
  <div class="offcanvas-header">
    <h3 class="offcanvas-title" id="offcanvasNavLabel"><b>Iwalewa Gallery</b></h3>
    <!-- Close button -->
    <button type="button" class="btn-close btn-danger" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" href="https://iwalewagallery.com">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="https://iwalewagallery.com/artists">Artists</a></li>
      <li class="nav-item"><a class="nav-link" href="https://iwalewagallery.com/artworks">Artworks</a></li>
      <!--<li class="nav-item"><a class="nav-link" href="./art-fairs">Fairs & Events</a></li>-->
      <li class="nav-item"><a class="nav-link" href="https://iwalewagallery.com/about">About Us</a></li>
      <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button">My Account</a>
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
            <li><a class='dropdown-item' href='#'>Dashboard</a></li>
          </ul>
        ";
      }
      ?>
    </li>
  </ul>
  </div>
  <div class="offcanvas-footer align-items-center mb-4 mx-2">
      <a href="https://www.youtube.com/@iwalewagalleryofart" target="blank" class="text-dark"><i class="fab fa-youtube p-1"></i></a>
      <a href="https://www.instagram.com/iwalewagalleryofart/" target="blank" class="text-dark"><i class="fab fa-instagram p-1"></i></a>
      <a href="https://x.com/iwalewagallery" target="blank" class="text-dark"><i class="fab fa-x-twitter p-1"></i></a>
      <!-- <a href="https://www.linkedin.com/company/iwalewagalleryofart" target="blank" class="text-dark"><i class="fab fa-linkedin-in p-1"></i></a> -->
      <a href="https://www.facebook.com/iwalewagalleryofarts/" target="blank" class="text-dark"><i class="fab fa-facebook-f p-1"></i></a>
    </div>
</div>