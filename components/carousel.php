<?php
require_once 'db/connection.php';
require_once 'responsive_images.php';
// Fetch 8 random artworks with images for faster carousel load
$result = $connect->query("SELECT id, title, image FROM artworks WHERE image IS NOT NULL AND image != '' ORDER BY RAND() LIMIT 8");
$carouselItems = [];
while ($row = $result->fetch_assoc()) {
  $imgPath = '';
  if (!empty($row['image'])) {
    if (strpos($row['image'], 'http://') === 0 || strpos($row['image'], 'https://') === 0) {
      // Cloudinary URL - use optimization proxy
      $imgPath = getOptimizedImageUrl($row['image'], 900);
    } else {
      // Local path from database
      $imgPath = 'uploads/' . $row['image'];
    }
  } else {
    $imgPath = 'images/placeholder.jpg';
  }
  $carouselItems[] = [
    'id' => $row['id'],
    'title' => htmlspecialchars($row['title']),
    'img' => $imgPath
  ];
}
?>
<div class="container-fluid carousel-fullscreen" style="margin-top: -50px;">
  <style>
    .carousel-bg {
      transition: background-image 0.3s ease-in-out;
    }
  </style>
  <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <?php foreach ($carouselItems as $i => $item): ?>
        <div class="carousel-item<?= $i === 0 ? ' active' : '' ?> align-items-center justify-content-center">
          <a href="product_descriptions?id=<?= $item['id'] ?>" style="display:block;">
            <img src="<?= htmlspecialchars($item['img']) ?>" loading="<?= $i === 0 ? 'eager' : 'lazy' ?>" class="d-block w-100 border border-4 border-dark" style="height:800px; width:100%; object-fit:cover;" title="<?= $item['title'] ?>" alt="<?= $item['title'] ?>" />
          </a>
          <div class="carousel-caption">
            <h5 class="fw-bold" style="font-size: 15px;"><?= $item['title'] ?></h5>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
  <!-- Dynamic caption color script -->
  <script>
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.carousel-item').forEach(function(item) {
      const img = item.querySelector('img');
      const caption = item.querySelector('.carousel-caption h5');
      if (!img || !caption) return;

      img.addEventListener('load', function() {
        try {
          const canvas = document.createElement('canvas');
          canvas.width = img.naturalWidth;
          canvas.height = img.naturalHeight;
          const ctx = canvas.getContext('2d');
          ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
          let r=0, g=0, b=0, count=0;
          const step = Math.max(1, Math.floor(canvas.width * canvas.height / 5000));
          for (let y = 0; y < canvas.height; y += step) {
            for (let x = 0; x < canvas.width; x += step) {
              const data = ctx.getImageData(x, y, 1, 1).data;
              r += data[0]; g += data[1]; b += data[2]; count++;
            }
          }
          const avg = (r + g + b) / (3 * count);
          if (avg < 128) {
            caption.classList.add('text-light');
            caption.classList.remove('text-dark');
            caption.style.textShadow = '0 0 8px #000, 0 0 2px #000';
          } else {
            caption.classList.add('text-dark');
            caption.classList.remove('text-light');
            caption.style.textShadow = '0 0 8px #fff, 0 0 2px #fff';
          }
        } catch (e) {}
      });
      if (img.complete) img.dispatchEvent(new Event('load'));
    });
  });
  </script>
</div>