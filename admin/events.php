<?php
session_start();
require_once __DIR__ . '/../db/connection.php';
require_once __DIR__ . '/config_cloudinary.php';

// Admin simple auth guard (reuse your admin session logic if present)

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
  header('Location: logina.php');
  exit;
}

// Handle POST to create event and upload hero and artworks
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle delete request (delete_event_id) first
    if (!empty($_POST['delete_event_id'])) {
      $delId = intval($_POST['delete_event_id']);
      $connect->begin_transaction();
      try {
        // delete event artworks
        $delArts = $connect->prepare("DELETE FROM event_artworks WHERE event_id = ?");
        $delArts->bind_param('i', $delId);
        $delArts->execute();

        // delete event
        $delEv = $connect->prepare("DELETE FROM events WHERE id = ?");
        $delEv->bind_param('i', $delId);
        $delEv->execute();

        $connect->commit();
        header('Location: events.php?deleted=1');
        exit;
      } catch (Exception $e) {
        $connect->rollback();
        $error = 'Delete failed: ' . $e->getMessage();
      }
    }
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $description = $_POST['description'] ?? '';
    $start_date = $_POST['start_date'] ?: null;
    $end_date = $_POST['end_date'] ?: null;
    $status = in_array($_POST['status'] ?? '', ['upcoming','ongoing','past']) ? $_POST['status'] : 'upcoming';

    if (!$title) {
        $error = 'Title is required';
    } else {
    if (!$slug) {
      $slug = preg_replace('/[^a-z0-9\-]+/i','-',strtolower($title));
    }

    // Upload hero image
    $hero_url = null;
    if (!empty($_FILES['hero']['tmp_name'])) {
      $upl = $cloudinary->uploadApi()->upload($_FILES['hero']['tmp_name'], [
        'folder' => 'iwalewa/events',
        'resource_type' => 'image',
        'quality' => 'auto',
        'format' => 'auto',
        'width' => 1200,
        'height' => 1200,
        'crop' => 'limit'
      ]);
      $hero_url = $upl['secure_url'] ?? null;
    }

    // Determine status from dates (date-based auto-status logic)
    $today = date('Y-m-d');
    $new_status = 'upcoming';
    if (!empty($start_date) && !empty($end_date)) {
      if ($start_date <= $today && $end_date >= $today) {
        $new_status = 'ongoing';
      } elseif ($start_date > $today) {
        $new_status = 'upcoming';
      } elseif ($end_date < $today) {
        $new_status = 'past';
      }
    } elseif (!empty($start_date) && empty($end_date)) {
      if ($start_date <= $today) $new_status = 'ongoing'; else $new_status = 'upcoming';
    } elseif (empty($start_date) && !empty($end_date)) {
      if ($end_date < $today) $new_status = 'past'; else $new_status = 'upcoming';
    } else {
      // no dates provided -> default to upcoming
      $new_status = 'upcoming';
    }

    // If this new event will be ongoing, demote existing ongoing event(s)
    $connect->begin_transaction();
    try {
      if ($new_status === 'ongoing') {
        $connect->query("UPDATE events SET status = 'past' WHERE status = 'ongoing'");
      }

      $stmt = $connect->prepare("INSERT INTO events (title, slug, description, hero_image, start_date, end_date, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
      $stmt->bind_param('sssssss', $title, $slug, $description, $hero_url, $start_date, $end_date, $new_status);
      $stmt->execute();
      $event_id = $stmt->insert_id;

      // commit after artworks upload will follow below (we'll commit here and continue inserting artworks)
      $connect->commit();
    } catch (Exception $e) {
      $connect->rollback();
      $error = 'Database error: ' . $e->getMessage();
    }

    // Upload artworks (multiple file inputs named artwork[])
    if (!empty($_FILES['artwork'])) {
      for ($i=0;$i<count($_FILES['artwork']['tmp_name']);$i++) {
        if (!$_FILES['artwork']['tmp_name'][$i]) continue;
        $upl = $cloudinary->uploadApi()->upload($_FILES['artwork']['tmp_name'][$i], [
          'folder' => 'iwalewa/events',
          'resource_type' => 'image',
          'quality' => 'auto',
          'format' => 'auto',
          'width' => 1200,
          'height' => 1200,
          'crop' => 'limit'
        ]);
        $img = $upl['secure_url'] ?? null;
        $titleArt = $_POST['artwork_title'][$i] ?? null;
        $ins = $connect->prepare("INSERT INTO event_artworks (event_id, title, image) VALUES (?, ?, ?)");
        $ins->bind_param('iss', $event_id, $titleArt, $img);
        $ins->execute();
      }
    }

    // After creating the event and uploading artworks, normalize statuses
    // so events starting within the next 8 days are treated as 'ongoing'.
    // This keeps admin-created events in sync with the frontend logic.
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

    $connect->begin_transaction();
    try {
      $connect->query($normalizeSql);

      // Ensure only one ongoing event remains (keep the most recent by start_date)
      $ongoingIds = [];
      $resO = $connect->query("SELECT id FROM events WHERE status = 'ongoing' ORDER BY start_date DESC, id DESC");
      if ($resO) {
        while ($row = $resO->fetch_assoc()) $ongoingIds[] = $row['id'];
      }
      if (count($ongoingIds) > 1) {
        $keep = array_shift($ongoingIds);
        $toDemote = implode(',', array_map('intval', $ongoingIds));
        if ($toDemote) {
          $connect->query("UPDATE events SET status = 'past' WHERE id IN ($toDemote)");
        }
      }

      $connect->commit();
    } catch (Exception $e) {
      $connect->rollback();
      // non-fatal: continue to redirect but log error
      error_log('Event normalization failed: ' . $e->getMessage());
    }

    header('Location: events.php?created=1');
    exit;
    }
}

require_once __DIR__ . '/header.php';
require_once __DIR__ . '/sidebar.php';

// Fetch existing events
$events = $connect->query('SELECT * FROM events ORDER BY start_date DESC, id DESC');

?>
<div class="container-fluid">
  <h2>Events Management</h2>
  <?php if (!empty($error)): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif; ?>
  <div class="card mb-3">
    <div class="card-body">
      <form method="POST" enctype="multipart/form-data">
        <div class="row mb-2">
          <div class="col-md-6">
            <label>Title</label>
            <input name="title" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label>Slug (optional)</label>
            <input name="slug" class="form-control">
          </div>
        </div>
        <div class="row mb-2">
          <div class="col-md-6"><label>Start date</label><input type="date" name="start_date" class="form-control"></div>
          <div class="col-md-6"><label>End date</label><input type="date" name="end_date" class="form-control"></div>
        </div>
        <div class="mb-2">
          <label>Hero image</label>
          <input type="file" name="hero" accept="image/*" class="form-control">
        </div>
        <div class="mb-2">
          <label>Artworks (multiple)</label>
          <input type="file" name="artwork[]" accept="image/*" multiple class="form-control">
        </div>
        <button class="btn btn-primary">Create Event</button>
      </form>
    </div>
  </div>

  <h3>Existing Events</h3>
  <div class="list-group">
    <?php if ($events && $events->num_rows): while ($ev = $events->fetch_assoc()): ?>
      <div class="list-group-item d-flex justify-content-between align-items-center">
        <div>
          <strong><?=htmlspecialchars($ev['title'])?></strong>
          <div class="text-muted small"><?=htmlspecialchars($ev['start_date'] . ' - ' . $ev['end_date'])?></div>
        </div>
        <div>
          <a class="btn btn-sm btn-outline-primary" href="../event.php?id=<?=intval($ev['id'])?>">View</a>
          <form method="POST" style="display:inline-block; margin-left:8px;" onsubmit="return confirm('Delete this event and its artworks? This cannot be undone.');">
            <input type="hidden" name="delete_event_id" value="<?=intval($ev['id'])?>">
            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
          </form>
        </div>
      </div>
    <?php endwhile; else: ?>
      <div class="list-group-item">No events yet.</div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
