<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Explore insightful articles about Nigerian art, culture, and contemporary art scene at Iwalewa Gallery's blog.">
  <meta name="keywords" content="Nigerian art, African art, contemporary art, art blog, art exhibitions, Iwalewa Gallery">
  <meta name="author" content="Iwalewa Gallery">
  
  <!-- Open Graph / Social Media Meta Tags -->
  <meta property="og:title" content="Art Insights & Culture | Iwalewa Gallery Blog">
  <meta property="og:description" content="Explore insightful articles about Nigerian art, culture, and contemporary art scene.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://www.iwalewagallery.com/blog">
  <!-- Add your actual image URL here -->
  <meta property="og:image" content="https://www.iwalewagallery.com/images/blog-preview.jpg">
  
  <!-- Twitter Card Meta Tags -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Art Insights & Culture | Iwalewa Gallery Blog">
  <meta name="twitter:description" content="Explore insightful articles about Nigerian art, culture, and contemporary art scene.">
  <meta name="twitter:image" content="https://www.iwalewagallery.com/images/blog-preview.jpg">
  
  <title>Art Insights & Culture | Iwalewa Gallery Blog</title>
  
  <!-- Canonical URL to avoid duplicate content -->
  <link rel="canonical" href="https://www.iwalewagallery.com/blog">
  
  
  <!-- Same stylesheets as your about.php -->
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
    /* Minimal custom CSS for image cropping and gradient text */
    .blog-img-container {
      height: 300px;
      overflow: hidden;
    }
    .blog-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }
    .blog-card:hover .blog-img {
      transform: scale(1.05);
    }
    .gradient-text {
      background: linear-gradient(90deg, #e31414, #89374a, #4f1322);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      text-fill-color: transparent;
    }
    /* Custom pagination styles to match brand */
    .pagination .page-link {
      color: #e31414;
      border: 1px solid #e31414;
      background: #fff;
      font-weight: 500;
      transition: background 0.3s, color 0.3s;
    }
    .pagination .page-item.active .page-link {
      color: #fff;
      background: linear-gradient(90deg, #e31414, #89374a, #4f1322);
      border: none;
      box-shadow: 0 2px 8px rgba(227,20,20,0.08);
    }
    .pagination .page-link:hover {
      background: linear-gradient(90deg, #e31414, #89374a, #4f1322);
      color: #fff;
      border: none;
    }
    .pagination .page-item.disabled .page-link {
      color: #aaa;
      background: #f8f9fa;
      border: 1px solid #dee2e6;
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

  <!-- Blog Header -->
  <div class="row container mx-auto mb-4">
    <div class="col-12 text-center">
      <h1 class="display-5 fw-bold gradient-text">Iwalewa Gallery Blog</h1>
      <p class="lead">Discover insights about Nigerian art, culture, and the contemporary art scene</p>
      <a href="blog_submit" class="btn btn-outline-light mt-3" style="border-color:#e31414;color:#e31414;">Submit your story</a>
    </div>
  </div>

  <!-- Featured Post -->
  <div class="row container mx-auto mb-5">
    <div class="col-12">
      <div class="card border-0 rounded-4 overflow-hidden">
        <div class="row g-0">
          <div class="col-lg-6">
            <div class="blog-img-container">
              <img src="pics/blog.jpg" alt="Exploring Contemporary Nigerian Art Movements" class="blog-img" loading="lazy">
            </div>
          </div>
          <div class="col-lg-6">
            <div class="card-body p-4 p-md-5 d-flex flex-column h-100">
              <span class="badge bg-warning text-dark mb-2 align-self-start">Featured</span>
              <h2 class="card-title h3">Exploring Contemporary Nigerian Art Movements</h2>
              <p class="card-text flex-grow-1">Dive into the vibrant world of contemporary Nigerian art as we explore the emerging movements, influential artists, and cultural influences shaping today's art scene across Nigeria and the diaspora.</p>
              <div class="d-flex align-items-center mt-3">
                <img src="uploads/becomin.jpg" alt="" class="author-img me-2" loading="lazy">
                <div>
                  <span class="d-block small fw-bold">Samuel Obioma</span>
                  <span class="d-block small text-muted">May 15, 2023</span>
                </div>
              </div>
              <!--<a href="blog_post.php?slug=exploring-contemporary-nigerian-art-movements" class="read-more mt-3">Read full article →</a>-->
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Blog Posts Grid -->
  <?php
    require_once __DIR__.'/db/connection.php';
  require_once __DIR__.'/db/blog_migrations.php';
  ensure_blog_tables($connect);

  $hasStatus = column_exists($connect, 'blog_posts', 'status');

  // Pagination setup
  $postsPerPage = 8;
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $postsPerPage;

    // Get total posts count
    $countQuery = $hasStatus ? "SELECT COUNT(*) as total FROM blog_posts WHERE status='published'" : "SELECT COUNT(*) as total FROM blog_posts";
    $totalResult = $connect->query($countQuery);
    $totalPosts = $totalResult ? (int)$totalResult->fetch_assoc()['total'] : 0;
    $totalPages = $totalPosts > 0 ? ceil($totalPosts / $postsPerPage) : 1;

    // Fetch paginated posts
    $postsQuery = $hasStatus ? "SELECT * FROM blog_posts WHERE status='published' ORDER BY created_at DESC LIMIT $postsPerPage OFFSET $offset" : "SELECT * FROM blog_posts ORDER BY created_at DESC LIMIT $postsPerPage OFFSET $offset";
    $result = $connect->query($postsQuery);
    if ($result && $result->num_rows > 0):
  ?>
  <div class="row container mx-auto mb-5">
    <div class="col-12">
      <h2 class="h4 mb-4 text-dark" style="color:#4f1322!important;">Latest Articles</h2>
    </div>
    <?php while($row = $result->fetch_assoc()): ?>
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="card blog-card h-100 border-0 shadow rounded-4">
          <div class="position-relative">
            <div class="blog-img-container">
              <img 
                src="<?php
                  if (!empty($row['image'])) {
                    echo htmlspecialchars(preg_match('/^https?:\/\//', $row['image']) ? $row['image'] : 'uploads/'.$row['image']);
                  } else {
                    echo 'images/blog-post-3.jpg';
                  }
                ?>"
                alt="<?= htmlspecialchars($row['title']) ?>" class="blog-img" loading="lazy">
            </div>
            <?php if (!empty($row['category'])): ?>
              <span class="position-absolute top-0 end-0 m-3 badge text-white" style="background:linear-gradient(90deg,#e31414,#89374a,#4f1322);">
                <?= htmlspecialchars($row['category']) ?>
              </span>
            <?php endif; ?>
          </div>
          <div class="card-body">
            <h3 class="card-title h5"><?= htmlspecialchars($row['title']) ?></h3>
            <p class="card-text"><?= htmlspecialchars(mb_strimwidth(strip_tags($row['content']),0,120,'...')) ?></p>
          </div>
          <div class="card-footer border-0 bg-transparent">
            <a href="blog_post?slug=<?= urlencode($row['slug']) ?>" class="fw-bold text-decoration-none" style="color:#e31414;">Read more →</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
  <!-- Pagination Controls -->
  <nav aria-label="Blog pagination">
    <ul class="pagination justify-content-center">
      <li class="page-item<?= $page <= 1 ? ' disabled' : '' ?>">
        <a class="page-link" href="?page=<?= $page-1 ?>" tabindex="-1">Previous</a>
      </li>
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item<?= $i == $page ? ' active' : '' ?>">
          <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
      <li class="page-item<?= $page >= $totalPages ? ' disabled' : '' ?>">
        <a class="page-link" href="?page=<?= $page+1 ?>">Next</a>
      </li>
    </ul>
  </nav>
  <?php else: ?>
    <div class="container my-5"><div class="alert alert-info">No blog posts found.</div></div>
  <?php endif; ?>

  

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
    const D = new Date(); 
    document.getElementById("demo").innerHTML = D.getFullYear();
  </script>
</body>
</html>