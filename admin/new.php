<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard/Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Google fonts -->
 <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">
  <style>

    .navbar-brand img {
      height: 50px;
    }

    .icon-group i {
      font-size: 18px;
      color: #333;
      margin: 0 8px;
    }

    .badge-custom {
      font-size: 10px;
      padding: 2px 6px;
      border-radius: 50%;
    }
  </style>
  <style type="text/css">
  body:before{
  content: 'Iwalewa Gallery';
  position: fixed;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
  z-index: -1;
  
  color: #f79621;
  font-size: 100px;
  font-weight: 500px;
  font-family: monospace;
  display: grid;
  justify-content: center;
  align-content: center;
  opacity: 0.2;
  transform: rotate(-45deg);

};
</style>
</head>
<body style="font-family: 'Commissioner';">

<nav class="navbar bg-white border-bottom fixed-top" style="max-height: 150px;">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <!-- Toggle button -->
    <button class="btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNav">
      <i class="fas fa-bars fa-lg text-secondary"></i>
    </button>

    <div class="d-none d-lg-block social-icons">
      <i class="fab fa-facebook-f p-1"></i>
      <i class="fab fa-instagram p-1"></i>
      <i class="fab fa-pinterest-p p-1"></i>
      <i class="fab fa-linkedin-in p-1"></i>
      <i class="fab fa-x-twitter p-1"></i>
    </div>

    <!-- Logo -->
    <a class="navbar-brand  mx-auto" href="#">
      <img src="pics/iwalewa-header.png" alt="Logo" style="width: 120px; height: 70px;">
    </a>

    <!-- Icons -->
    <div class="icon-group d-flex align-items-center">
      <i class="far fa-heart"></i>
      <div class="position-relative">
        <i class="fas fa-shopping-bag"></i>
        <span class="badge bg-secondary badge-custom position-absolute top-0 start-100 translate-middle">0</span>
      </div>
      <i class="far fa-user"></i>
    </div>
  </div>
<style>
  @media (min-width: 992px) {
  .nav-item.dropdown:hover .dropdown-menu {
    display: block;
    margin-top: 0;
  }
}

</style>


<div class="container-fluid justify-content-center">
   <nav class="navbar navbar-expand-lg navbar-light bg-white border-top">
    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button">Artworks</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Painting Arints</a></li>
            <li><a class="dropdown-item" href="#">Abstract Art</a></li>
            <li><a class="dropdown-item" href="#">Landscape Art</a></li>
            <li><a class="dropdown-item" href="#">Boho Art</a></li>
            <li><a class="dropdown-item" href="#">All Products</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="#">Original Paintings</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Artists</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Artwork</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Fairs & Events</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Blog</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">My Account</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Login</a></li>
            <li><a class="dropdown-item" href="#">Register</a></li>
            <li><a class="dropdown-item" href="#">Dashboard</a></li>
          </ul>
        </li>
      </ul>
    </div>
   </nav>
 </div>

<!-- Offcanvas Menu -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNav">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title">Menu</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
      <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button">Artworks</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Painting Arints</a></li>
            <li><a class="dropdown-item" href="#">Abstract Art</a></li>
            <li><a class="dropdown-item" href="#">Landscape Art</a></li>
            <li><a class="dropdown-item" href="#">Boho Art</a></li>
            <li><a class="dropdown-item" href="#">All Products</a></li>
          </ul>
        </li>
      <li class="nav-item"><a class="nav-link" href="#">Original Paintings</a></li>
      <li class="nav-item"><a class="nav-link" href="#">Nature Photography Prints</a></li>
      <li class="nav-item"><a class="nav-link" href="#">Frame Sets</a></li>
      <li class="nav-item"><a class="nav-link" href="#">Blog</a></li>
       <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button">My Account</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Login</a></li>
            <li><a class="dropdown-item" href="#">Register</a></li>
            <li><a class="dropdown-item" href="#">Dashboard</a></li>
          </ul>
        </li>
    </ul>
  </div>
</div>
</nav>
</div>
<div class="container-fluid mt-4">
  <div class="d-flex justify-content-between mb-3" style="margin-top: 150px">
    <h2>Artwork Management</h2>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addArtModal">
      <i class="bi bi-plus"></i> Add Artwork
    </button>
  </div>

  <!-- Artworks Table -->
  <div class="table-responsive">
    <table class="table table-hover" id="artworksTable">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Image</th>
          <th>Title</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody><!-- AJAX loads here --></tbody>
    </table>
  </div>
</div>

<!-- Add Artwork Modal -->
<div class="modal fade" id="addArtModal">
  <!-- Modal content here -->
</div>

<script>
// Load artworks
function loadArtworks() {
  $.ajax({
    url: '../ajax/new.php?action=get',
    success: function(data){
      let html = '';
      data.forEach(artwork => {
        html += `
          <tr>
            <td>${artwork.id}</td>
            <td><img src="../${artwork.image}" height="50"></td>
            <td>${artwork.title}</td>
            <td>$${artwork.price}</td>
            <td>${artwork.stock}</td>
            <td>
              <button class="btn btn-sm btn-warning" onclick="editArtwork(${artwork.id})">
                Edit
              </button>
              <button class="btn btn-sm btn-danger" onclick="deleteArtwork(${artwork.id})">
                Delete
              </button>
            </td>
          </tr>
        `;
      });
      $('#artworksTable tbody').html(html);
    }
  });
}
$(document).ready(loadArtworks);
</script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>