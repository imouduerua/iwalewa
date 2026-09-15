<?php
require_once __DIR__ . '/db/connection.php';

$id = null;
if (!empty($_GET['id'])) $id = intval($_GET['id']);
elseif (!empty($_GET['slug'])) {
    $slug = $connect->real_escape_string($_GET['slug']);
    $r = $connect->query("SELECT id FROM events WHERE slug='{$slug}' LIMIT 1");
    if ($r && $row = $r->fetch_assoc()) $id = intval($row['id']);
}

if (!$id) {
    header('Location: event');
    exit;
}

$stmt = $connect->prepare("SELECT id, title, description, hero_image, start_date, end_date, status FROM events WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$event = $res->fetch_assoc();
if (!$event) { header('Location: event'); exit; }

$arts = [];
$artSt = $connect->prepare(
  "SELECT ea.id as ea_id, ea.title as ea_title, ea.image as ea_image, ea.product_id as product_id,
      a.price as product_price, a.description as product_description
   FROM event_artworks ea
   LEFT JOIN artworks a ON ea.product_id = a.id
   WHERE ea.event_id = ? ORDER BY ea.id ASC"
);
$artSt->bind_param('i',$id);
$artSt->execute();
$artRes = $artSt->get_result();
while ($r = $artRes->fetch_assoc()) $arts[] = $r;

?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="icon" href="https://iwalewagallery.com/pics/iwalewa_gallery_of_arts.png" type="image/png">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/carousel/carousel.thumbs.css"/>
</head>
<body class="container-fluid" style="font-family: 'Commissioner';">
  <header>
   <!--HEADER TAG-->
   <?php include 'components/header.php';?>
   <?php include 'components/offcanvas_sm.php';?>
  </header>
<div class="container mt-4">
  <div class="row">
    <div class="col-12">
      <div class="card mb-3">
        <?php if (!empty($event['hero_image'])): ?>
          <img src="<?=htmlspecialchars($event['hero_image'])?>" class="card-img-top" style="object-fit:cover; max-height:400px;" alt="<?=htmlspecialchars($event['title'])?>">
        <?php endif; ?>
        <div class="card-body">
          <h2><?=htmlspecialchars($event['title'])?></h2>
          <p class="text-muted"><?=htmlspecialchars($event['start_date'] . ' - ' . $event['end_date'])?></p>
          <p><?=nl2br(htmlspecialchars($event['description']))?></p>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <?php foreach ($arts as $art): ?>
      <div class="col-6 col-md-4 col-lg-3 mb-3">
        <div class="card h-100">
          <a href="<?=htmlspecialchars($art['ea_image'])?>" target="_blank"><img src="<?=htmlspecialchars($art['ea_image'])?>" class="card-img-top" style="height:220px; object-fit:cover;"></a>
          <div class="card-body p-2 d-flex flex-column">
            <div class="small text-muted mb-1"><?=htmlspecialchars($art['ea_title'])?></div>
            <?php if (!empty($art['product_description'])): ?>
              <div class="text-sm mb-2" style="flex:0 0 auto; font-size:0.9rem; color:#444;"><?=htmlspecialchars(mb_strimwidth($art['product_description'],0,120,'...'))?></div>
            <?php else: ?>
              <div class="text-sm mb-2" style="flex:0 0 auto; font-size:0.9rem; color:#666;">No additional description.</div>
            <?php endif; ?>

            <div class="mt-auto">
              <?php
                // Build contact links (WhatsApp + email). Uses gallery WhatsApp in about.php and site email.
                $waPhone = '2348072864925'; // fallback WhatsApp number used elsewhere on the site
                $host = $_SERVER['HTTP_HOST'];
                $uri = $_SERVER['REQUEST_URI'];
                $currentUrl = "https://{$host}{$uri}";
                $artTitle = !empty($art['ea_title']) ? $art['ea_title'] : 'Artwork';
                $eventTitle = !empty($event['title']) ? $event['title'] : '';
                $waText = "Hello, I'm interested in '{$artTitle}' from '{$eventTitle}'. Here is the link: {$currentUrl}";
                $waHref = 'https://wa.me/' . $waPhone . '?text=' . rawurlencode($waText);
                $mailto = 'mailto:info@iwalewagallery.com'
                  . '?subject=' . rawurlencode("Interest in {$artTitle}")
                  . '&body=' . rawurlencode("Hello,%0D%0A%0D%0AI am interested in '{$artTitle}' from the event '{$eventTitle}'.%0D%0ALink: {$currentUrl}%0D%0A%0D%0APlease let me know the next steps.%0D%0A%0D%0AThanks.");

                // If a price exists show it; otherwise show 'Price on request'
                if (!empty($art['product_price']) || $art['product_price'] === '0' || $art['product_price'] === 0) {
              ?>
                  <div class="fw-bold mb-2">$<?=number_format((float)$art['product_price'], 2)?></div>
              <?php } else { ?>
                  <div class="text-muted mb-2">Price on request</div>
              <?php } ?>
              <button type="button" class="btn btn-sm border-danger w-100" style="" data-bs-toggle="modal" data-bs-target="#eventContactModal<?=intval($art['ea_id'])?>">Purchase</button>

              <!-- Contact modal for this artwork -->
              <div class="modal fade" id="eventContactModal<?=intval($art['ea_id'])?>" tabindex="-1" aria-labelledby="eventContactLabel<?=intval($art['ea_id'])?>" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="eventContactLabel<?=intval($art['ea_id'])?>">Contact about "<?=htmlspecialchars($artTitle)?>"</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <p class="mb-3">Choose how you'd like to contact us to purchase this artwork.</p>
                      <a href="<?=htmlspecialchars($waHref)?>" target="_blank" rel="noopener" class="btn btn-sm border-danger w-100 mb-2 text-danger"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                      <a href="<?=htmlspecialchars($mailto)?>" class="btn btn-sm border-danger w-100 text-danger"><i class="fas fa-envelope"></i> Email</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

  <!-- Footer -->
    <?php include 'components/footer.php';?>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="components/toggle.js"></script>
</body>
</html>