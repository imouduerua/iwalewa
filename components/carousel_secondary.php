<?php
$carouselFile = __DIR__ . '/../carousel_instagram.json';
$carousel = [];
if (file_exists($carouselFile)) {
    $carousel = json_decode(file_get_contents($carouselFile), true) ?: [];
    $carousel = array_reverse($carousel); // Show latest first
}
?>
<div class="container my-4">
  <h4 class="mb-3" style="background: linear-gradient(blue, teal); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text;">Featured Artworks</h4>
  <?php if (count($carousel) > 0): ?>
  <div id="secondaryCarousel" class="carousel slide" data-bs-ride="carousel" style="max-width:500px; margin:auto;">
    <div class="carousel-inner">
      <?php foreach ($carousel as $i => $item):
        $img = $item['img'];
        $alt = htmlspecialchars($item['alt'] ?? 'Instagram post');
        $link = $item['link'] ?? '#';
        $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
      ?>
      <div class="carousel-item<?= $i === 0 ? ' active' : '' ?>">
        <?php if (in_array($ext, ['mp4','webm','mov'])): ?>
          <a href="<?= htmlspecialchars($link) ?>" target="_blank">
            <video src="<?= htmlspecialchars($img) ?>" class="d-block w-100" style="height:300px; object-fit:cover;" controls muted autoplay loop></video>
          </a>
        <?php else: ?>
          <a href="<?= htmlspecialchars($link) ?>" target="_blank">
            <img src="<?= htmlspecialchars($img) ?>" class="d-block w-100" alt="<?= $alt ?>" style="height:300px; object-fit:cover;">
          </a>
        <?php endif; ?>
        <div class="carousel-caption d-none d-md-block">
          <h5><?= $alt ?></h5>
          <p><a href="<?= htmlspecialchars($link) ?>" target="_blank" class="text-white text-decoration-underline">View on Instagram</a></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#secondaryCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#secondaryCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
  <?php else: ?>
    <div class="alert alert-info text-center">No featured artworks yet. Add some in the admin panel!</div>
  <?php endif; ?>
</div>
