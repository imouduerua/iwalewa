<!DOCTYPE html>
<html lang="en">
  <?php
  require_once 'db/connection.php';

  // If debug flag is present, enable error reporting and register a shutdown
  // handler that logs fatal errors to a cache file for diagnosis.
  if (!empty($_GET['debug']) && $_GET['debug'] === '1') {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
    register_shutdown_function(function() {
      $err = error_get_last();
      if ($err) {
        $logPath = __DIR__ . '/cache/debug_art_fairs_error.log';
        $data = [
          'ts' => date('c'),
          'error' => $err,
          'request_uri' => $_SERVER['REQUEST_URI'] ?? null,
        ];
        @file_put_contents($logPath, json_encode($data, JSON_PRETTY_PRINT) . "\n", FILE_APPEND | LOCK_EX);
        // also output a small visible marker
        echo "<!-- DEBUG ERROR LOGGED -->";
      }
    });
  }

  // Normalize statuses based on start/end dates so the frontend shows correct sections.
  // Treat any event that starts within the next 8 days as 'ongoing' so it appears
  // in the Current Event section (gives a short pre-live window where events
  // become prominent before their start_date).
  $normalizeSql = "UPDATE events SET status =
    CASE
      WHEN start_date IS NOT NULL AND end_date IS NOT NULL AND start_date <= CURDATE() AND end_date >= CURDATE() THEN 'ongoing'
      WHEN end_date IS NOT NULL AND end_date < CURDATE() THEN 'past'
      WHEN start_date IS NOT NULL AND start_date > CURDATE() AND start_date <= DATE_ADD(CURDATE(), INTERVAL 8 DAY) THEN 'ongoing'
      WHEN start_date IS NOT NULL AND start_date > DATE_ADD(CURDATE(), INTERVAL 8 DAY) THEN 'upcoming'
      WHEN start_date IS NOT NULL AND end_date IS NULL AND start_date <= DATE_ADD(CURDATE(), INTERVAL 8 DAY) THEN 'ongoing'
      WHEN start_date IS NOT NULL AND end_date IS NULL AND start_date > DATE_ADD(CURDATE(), INTERVAL 8 DAY) THEN 'upcoming'
      ELSE status
    END";
  $connect->query($normalizeSql);

  // Ensure only one ongoing event remains (keep the most recent by start_date)
  $ongoingIds = [];
  $resO = $connect->query("SELECT id FROM events WHERE status = 'ongoing' ORDER BY start_date DESC, id DESC");
  if ($resO) {
    while ($row = $resO->fetch_assoc()) $ongoingIds[] = $row['id'];
  }
  if (count($ongoingIds) > 1) {
    // keep first, demote others to past
    $keep = array_shift($ongoingIds);
    $toDemote = implode(',', array_map('intval', $ongoingIds));
    if ($toDemote) {
      $connect->query("UPDATE events SET status = 'past' WHERE id IN ($toDemote)");
    }
  }

  // Fetch grouped events
  $ongoingQ = $connect->query("SELECT id, title, slug, description, hero_image, start_date, end_date, status FROM events WHERE status = 'ongoing' ORDER BY start_date DESC LIMIT 1");
  // If no explicit ongoing event exists (due to timing or normalization delays),
  // we'll pick an event that starts within the next 8 days as a fallback so
  // the Current Event section still shows something useful.
  $currentEvent = null;
  if ($ongoingQ && $ongoingQ->num_rows > 0) {
    $currentEvent = $ongoingQ->fetch_assoc();
  } else {
    $fbSt = $connect->prepare(
      "SELECT id, title, slug, description, hero_image, start_date, end_date, status
       FROM events
       WHERE (start_date IS NOT NULL AND start_date <= DATE_ADD(CURDATE(), INTERVAL 8 DAY) AND (end_date IS NULL OR end_date >= CURDATE()))
       OR status = 'ongoing'
       ORDER BY start_date ASC LIMIT 1"
    );
    $fbSt->execute();
    $fbRes = $fbSt->get_result();
    if ($fbRes && $fbRes->num_rows > 0) $currentEvent = $fbRes->fetch_assoc();
  }
  $pastQ = $connect->query("SELECT id, title, slug, description, hero_image, start_date, end_date, status FROM events WHERE status = 'past' ORDER BY start_date DESC");

  // Debug output (visible only when ?debug=1 is present) to help diagnose live/production issues
  if (!empty($_GET['debug']) && $_GET['debug'] === '1') {
    $totR = $connect->query("SELECT COUNT(*) AS c FROM events");
    $tot = $totR ? ($totR->fetch_assoc()['c'] ?? 0) : 0;
    $ongoR = $connect->query("SELECT COUNT(*) AS c FROM events WHERE status='ongoing'");
    $ongo = $ongoR ? ($ongoR->fetch_assoc()['c'] ?? 0) : 0;
    $upR = $connect->query("SELECT COUNT(*) AS c FROM events WHERE status='upcoming'");
    $up = $upR ? ($upR->fetch_assoc()['c'] ?? 0) : 0;
    $pastR = $connect->query("SELECT COUNT(*) AS c FROM events WHERE status='past'");
    $past = $pastR ? ($pastR->fetch_assoc()['c'] ?? 0) : 0;

    $debugData = [
      'ts' => date('c'),
      'host' => $_SERVER['HTTP_HOST'] ?? null,
      'total_events' => $tot,
      'ongoing' => $ongo,
      'upcoming' => $up,
      'past' => $past,
      'currentEvent' => $currentEvent ?: null,
      'mysqli_error' => $connect->error ?: null,
      'request_uri' => $_SERVER['REQUEST_URI'] ?? null,
    ];

    // Attempt to write the debug info to a cache file (silently ignore failures)
    $logPath = __DIR__ . '/cache/debug_art_fairs.log';
    @file_put_contents($logPath, json_encode($debugData, JSON_PRETTY_PRINT) . "\n", FILE_APPEND | LOCK_EX);

    // Also emit a small HTML-visible debug block and comment marker for quick checks
    echo "<!-- DEBUG: written to cache/debug_art_fairs.log -->";
    echo "<div style='padding:12px;background:#fff;border:2px solid #eaeaea;margin:12px;'>";
    echo "<pre style='white-space:pre-wrap; font-size:0.9rem;'>";
    echo "Total events: {$tot}\n";
    echo "Ongoing: {$ongo} | Upcoming: {$up} | Past: {$past}\n";
    echo "CurrentEvent: ";
    if ($currentEvent) {
      echo htmlspecialchars(print_r($currentEvent, true));
    } else {
      echo "(none)\n";
    }
    if ($connect->error) echo "\nLast SQL error: " . htmlspecialchars($connect->error) . "\n";
    echo "</pre></div>";
  }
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
  <!-- Ongoing / Current Event -->
  <div class="mb-5">
    <h2 class="section-title mb-4">Current Event</h2>
    <div class="row justify-content-center">
        <?php if ($currentEvent):
          $ev = $currentEvent;
          // thumbnails for this event
          $thumbs = [];
          $tst = $connect->prepare("SELECT image FROM event_artworks WHERE event_id = ? ORDER BY id ASC LIMIT 4");
          $tst->bind_param('i', $ev['id']);
          $tst->execute();
          $trs = $tst->get_result();
          while ($tr = $trs->fetch_assoc()) $thumbs[] = $tr['image'];
      ?>
        <div class="col-12 col-md-10 col-lg-8">
          <div class="card product-card h-100 border-0 shadow-lg position-relative" style="border: 2.5px solid; border-image: linear-gradient(90deg,#e31414,#89374a,#4f1322) 1; box-shadow: 0 8px 32px rgba(227,20,20,0.12), 0 1.5px 8px rgba(79,19,34,0.10); border-radius:18px;">
            <span class="badge bg-danger position-absolute top-0 start-0 m-3 px-3 py-2 fs-6" style="z-index:2; letter-spacing:1px;">LIVE</span>
            <div class="product-image-container" style="height:320px; overflow:hidden; border-radius:18px 18px 0 0;">
              <a href="event?id=<?=intval($ev['id'])?>"><img src="<?=htmlspecialchars($ev['hero_image'] ?: 'pics/placeholder.jpg')?>" class="w-100 product-image" style="height:100%; object-fit:cover; aspect-ratio:16/9; border-radius:18px 18px 0 0;" alt="<?=htmlspecialchars($ev['title'])?>"></a>
            </div>
            <div class="card-body text-center py-4">
              <h4 class="card-title mb-2 fair-title" style="font-size:1.7rem; font-weight:700; color:#4f1322; letter-spacing:1px;"><?=htmlspecialchars($ev['title'])?></h4>
              <div class="fair-date mb-3 text-secondary" style="font-size:1.1rem;"><?=htmlspecialchars($ev['start_date'] . ' - ' . $ev['end_date'])?></div>
              <p class="mb-3 text-muted" style="max-width:820px;margin:0 auto;"><?=htmlspecialchars(substr($ev['description'],0,220))?><?php if (strlen($ev['description'])>220) echo '...'; ?></p>
              <a href="event?id=<?=intval($ev['id'])?>" class="fair-link btn-gallery btn-lg px-5 py-2" style="border-radius:8px; font-weight:600;">View Fair</a>
            </div>
          </div>
        </div>
      <?php else: ?>
        <div class="col-12 col-md-10 col-lg-8">
          <div class="card p-4 text-center border-0 shadow-sm">
            <h4>No live event right now</h4>
            <p class="text-muted">Check upcoming and past events below.</p>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Upcoming Events removed: events are date-driven and will appear as Current or Past -->

  <!-- Past Events -->
  <div class="mb-5">
    <h2 class="section-title mb-4">Past Events</h2>
    <div class="row g-4">
        <?php if ($pastQ && $pastQ->num_rows): while ($ev = $pastQ->fetch_assoc()): ?>
        <div class="col-12 col-md-6 col-lg-4">
          <div class="card h-100 shadow-sm border-0">
            <a href="event?id=<?=intval($ev['id'])?>"><?php if (!empty($ev['hero_image'])): ?><img src="<?=htmlspecialchars($ev['hero_image'])?>" class="card-img-top" style="height:220px; object-fit:cover;" alt="<?=htmlspecialchars($ev['title'])?>"><?php else: ?><img src="pics/placeholder.jpg" class="card-img-top" style="height:220px; object-fit:cover;" alt="placeholder"><?php endif; ?></a>
            <div class="card-body">
              <h5 class="card-title mb-1"><?=htmlspecialchars($ev['title'])?></h5>
              <div class="text-muted small mb-2"><?=htmlspecialchars($ev['start_date'] . ' - ' . $ev['end_date'])?></div>
              <!-- Artwork thumbnails removed: artworks will display on the event detail page when clicked -->
              <a href="event?id=<?=intval($ev['id'])?>" class="btn-gallery-outline btn-sm">View event</a>
            </div>
          </div>
        </div>
      <?php endwhile; else: ?>
        <div class="col-12"><p class="text-muted">No past events yet.</p></div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Row for Past Events and Upcoming Events -->
  <div class="row g-4">
    <div class="row g-4">
      <!-- Past Event -->
      <!-- <div class="col-12 col-md-6 col-lg-5 mx-auto">
        <h2 class="section-title" style="font-size:1.3rem;">Past Event</h2>
        <div class="card product-card h-100 border-0 shadow-lg position-relative" style="border: 2.5px solid; border-image: linear-gradient(90deg,#aaa,#ccc,#eee) 1; box-shadow: 0 8px 32px rgba(79,19,34,0.10), 0 1.5px 8px rgba(79,19,34,0.10); border-radius:18px;">
          <span class="badge bg-secondary position-absolute top-0 start-0 m-3 px-3 py-2 fs-6" style="z-index:2; letter-spacing:1px;">PAST</span>
          <div class="product-image-container" style="height:230px; overflow:hidden; border-radius:18px 18px 0 0;">
            <img src="pics/emmanuel_isaiah.jpg" class="w-100 product-image" style="height:100%; object-fit:cover; aspect-ratio:4/3; border-radius:18px 18px 0 0;" alt="Past Event 1">
          </div>
          <div class="card-body text-center py-4">
            <h5 class="card-title mb-2 fair-title" style="font-size:1.2rem; font-weight:600; color:#4f1322; letter-spacing:1px;">Art Basel 2025</h5>
            <div class="fair-date mb-3 text-secondary" style="font-size:1rem;">June 19 – 22, 2025</div>
            <button type="button" class="fair-link btn btn-outline-dark px-4 py-2" style="border-radius:8px; font-weight:500;" data-bs-toggle="modal" data-bs-target="#pastEventModal">View Fair</button>
          </div>
        </div>
      </div> -->
      <!-- Upcoming Event -->
      <!-- <div class="col-12 col-md-6 col-lg-5 mx-auto">
        <h2 class="section-title" style="font-size:1.3rem;">Upcoming Event</h2>
        <div class="card product-card h-100 border-0 shadow-lg position-relative" style="border: 2.5px solid; border-image: linear-gradient(90deg,#4f1322,#89374a,#e31414) 1; box-shadow: 0 8px 32px rgba(79,19,34,0.10), 0 1.5px 8px rgba(79,19,34,0.10); border-radius:18px;">
          <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-3 px-3 py-2 fs-6" style="z-index:2; letter-spacing:1px;">UPCOMING</span>
          <div class="product-image-container" style="height:230px; overflow:hidden; border-radius:18px 18px 0 0;">
            <img src="pics/art5.jpg" class="w-100 product-image" style="height:100%; object-fit:cover; aspect-ratio:4/3; border-radius:18px 18px 0 0;" alt="Upcoming Event 1">
          </div>
          <div class="card-body text-center py-4">
            <h5 class="card-title mb-2 fair-title" style="font-size:1.2rem; font-weight:600; color:#4f1322; letter-spacing:1px;">Hamptons Fine Art Fair 2025</h5>
            <div class="fair-date mb-3 text-secondary" style="font-size:1rem;">August 10 – 13, 2025</div>
            <button type="button" class="fair-link btn btn-outline-danger px-4 py-2" style="border-radius:8px; font-weight:500;" data-bs-toggle="modal" data-bs-target="#upcomingEventModal">View Fair</button> -->
  <!-- Modals for event details -->
  <!-- Current Event Modal -->
  <div class="modal fade" id="currentEventModal" tabindex="-1" aria-labelledby="currentEventModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background:linear-gradient(90deg,#e31414,#89374a,#4f1322); color:#fff;">
        <h5 class="modal-title" id="currentEventModalLabel">October Rain 2025</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="currentEventCarousel" class="carousel slide mb-3" data-bs-ride="carousel">
          <div class="carousel-inner rounded">
            <div class="carousel-item active">
              <img src="pics/2.jpg" class="d-block w-100" style="max-height:400px; object-fit:cover;" alt="Lagos Art Now 1">
            </div>
            <div class="carousel-item">
              <img src="pics/3.jpg" class="d-block w-100" style="max-height:400px; object-fit:cover;" alt="Lagos Art Now 2">
            </div>
            <div class="carousel-item">
              <img src="pics/4.jpg" class="d-block w-100" style="max-height:400px; object-fit:cover;" alt="Lagos Art Now 3">
            </div>
            <div class="carousel-item">
              <img src="pics/5.jpg" class="d-block w-100" style="max-height:400px; object-fit:cover;" alt="Lagos Art Now 4">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#currentEventCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#currentEventCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
        <p><strong>Date:</strong> October 4th – 18th, 2025</p>
        <p><strong>Location:</strong> Iwalewa Gallery of Arts, Lekki Phase 1, Lagos.</p>
        <p> Experience the vibrant contemporary art scene of Lagos with works from leading and emerging artists. The fair features live performances, panel discussions, and exclusive previews of new collections.</p>
        <ul>
          <li>Curated exhibitions</li>
          <li>Meet the artists</li>
          <li>Workshops & talks</li>
          <li>VIP opening night</li>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Past Event Modal -->
<div class="modal fade" id="pastEventModal" tabindex="-1" aria-labelledby="pastEventModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-secondary text-white">
        <h5 class="modal-title" id="pastEventModalLabel">Art Basel 2025</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="pastEventCarousel" class="carousel slide mb-3" data-bs-ride="carousel">
          <div class="carousel-inner rounded">
            <div class="carousel-item active">
              <img src="pics/emmanuel_isaiah.jpg" class="d-block w-100" style="max-height:400px; object-fit:cover;" alt="Art Basel 2025 1">
            </div>
            <div class="carousel-item">
              <img src="pics/placeholder.jpg" class="d-block w-100" style="max-height:400px; object-fit:cover;" alt="Art Basel 2025 2">
            </div>
            <div class="carousel-item">
              <img src="pics/1.png" class="d-block w-100" style="max-height:400px; object-fit:cover;" alt="Art Basel 2025 3">
            </div>
            <div class="carousel-item">
              <img src="pics/0.png" class="d-block w-100" style="max-height:400px; object-fit:cover;" alt="Art Basel 2025 4">
            </div>
            <div class="carousel-item">
              <img src="pics/art3.jpg" class="d-block w-100" style="max-height:400px; object-fit:cover;" alt="Art Basel 2025 5">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#pastEventCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#pastEventCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
        <p><strong>Date:</strong> June 19 – 22, 2025</p>
        <p><strong>Location:</strong> Basel, Switzerland</p>
        <p><strong>Description:</strong> Art Basel 2025 brought together artists, collectors, and galleries from around the world. Highlights included special installations, artist talks, and a record number of international visitors.</p>
        <ul>
          <li>Global gallery showcase</li>
          <li>Special installations</li>
          <li>Artist meet & greet</li>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Upcoming Event Modal -->
<div class="modal fade" id="upcomingEventModal" tabindex="-1" aria-labelledby="upcomingEventModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title" id="upcomingEventModalLabel">Hamptons Fine Art Fair 2025</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="upcomingEventCarousel" class="carousel slide mb-3" data-bs-ride="carousel">
          <div class="carousel-inner rounded">
            <div class="carousel-item active">
              <img src="pics/art5.jpg" class="d-block w-100" style="max-height:400px; object-fit:cover;" alt="Hamptons Fine Art Fair 2025 1">
            </div>
            <div class="carousel-item">
              <img src="pics/placeholder.jpg" class="d-block w-100" style="max-height:400px; object-fit:cover;" alt="Hamptons Fine Art Fair 2025 2">
            </div>
            <div class="carousel-item">
              <img src="pics/art7.jpg" class="d-block w-100" style="max-height:400px; object-fit:cover;" alt="Hamptons Fine Art Fair 2025 3">
            </div>
            <div class="carousel-item">
              <img src="pics/1.png" class="d-block w-100" style="max-height:400px; object-fit:cover;" alt="Hamptons Fine Art Fair 2025 4">
            </div>
            <div class="carousel-item">
              <img src="pics/0.png" class="d-block w-100" style="max-height:400px; object-fit:cover;" alt="Hamptons Fine Art Fair 2025 5">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#upcomingEventCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#upcomingEventCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
        <p><strong>Date:</strong> August 10 – 13, 2025</p>
        <p><strong>Location:</strong> Hamptons, New York</p>
        <p><strong>Description:</strong> The Hamptons Fine Art Fair 2025 will feature top galleries, exclusive previews, and a summer celebration of art in the Hamptons. Don’t miss the chance to discover new artists and enjoy the beautiful setting.</p>
        <ul>
          <li>VIP preview night</li>
          <li>Gallery tours</li>
          <li>Outdoor installations</li>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div style="margin-top:5%;">
 <?php include 'components/footer.php'; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
