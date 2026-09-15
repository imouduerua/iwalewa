<?php
// wishlist_view.php - User's wishlist page
require_once 'db/connection.php';
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login-user/login');
    exit;
}

// Get user id
$user = $_SESSION['username'];
$userRes = $connect->prepare('SELECT id FROM users WHERE email = ?');
$userRes->bind_param('s', $user);
$userRes->execute();
$userRes->bind_result($userId);
$userRes->fetch();
$userRes->close();
if (!$userId) {
    echo '<div class="container mt-5"><h4>User not found.</h4></div>';
    exit;
}

// Fetch wishlisted artworks
$stmt = $connect->prepare('SELECT a.* FROM wishlist w JOIN artworks a ON w.artwork_id = a.id WHERE w.user_id = ? ORDER BY w.created_at DESC');
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="robots" content="noindex, nofollow">
    <?php include 'components/head.php';?>
    <link rel="icon" href="https://iwalewagallery.com/pics/iwalewa_gallery_of_arts.png" type="image/png">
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
 </style>

</head>
<body class="container-fluid" style="font-family: 'Commissioner';">
  <header>
   <!--HEADER TAG-->
   <?php include 'components/header.php';?>
  </header>

<!--OFFCANVAS MENU-->
<?php include 'components/offcanvas_sm.php';?>
<div class="container-fluid">
    <h2 class="mb-4" style="background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text; text-decoration: underline;">My Wishlist</h2>
    <div class="row" id="wishlist-list">
        <?php if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
                $id = $row['id'];
                $title = htmlspecialchars(ucwords(strtolower($row['title'])));
                $artist = htmlspecialchars(ucwords(strtolower($row['artist'])));
                $year = $row['year'];
                $image = $row['image'];
                $imagePath = "uploads/$image";
                if (!file_exists($imagePath)) {
                    $imagePath = "images/placeholder.jpg";
                }
        ?>
        <div class="col-sm-6 col-md-4 col-lg-3 mt-4 mb-4">
            <div class="card product-card h-100 border-0">
                <div class="product-image-container">
                    <a href="product_descriptions?id=<?= $id ?>">
                        <img src="<?= $imagePath ?>" alt="<?= $title ?>" class="product-image">
                    </a>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0"><?= $title ?>, <span class="h6"><?= $year ?></span></h5>
                        <button type="button" class="btn btn-link p-0 remove-wishlist-btn ms-2" data-artwork-id="<?= $id ?>" title="Remove from Wishlist">
                            <i class="fa fa-trash text-danger fs-5"></i>
                        </button>
                    </div>
                    <p class="text-muted mb-0 mt-2"><?= $artist ?></p>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
            <div class="col-12 text-center py-5"><h4>No items in your wishlist.</h4></div>
        <?php endif; ?>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.remove-wishlist-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      var artworkId = this.getAttribute('data-artwork-id');
      fetch('wishlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'artwork_id=' + encodeURIComponent(artworkId) + '&action=remove'
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          this.closest('.col-sm-6').remove();
        }
      });
    });
  });
});
</script>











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
