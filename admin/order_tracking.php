<?php
// admin/order_tracking.php - minimal UI to add tracking numbers for orders
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: logina.php');
    exit;
}
require_once __DIR__ . '/../db/connection.php';

// Fetch recent orders
$rows = [];
$stmt = $connect->prepare('SELECT id, product_title, price, status, email, created_at FROM orders ORDER BY created_at DESC LIMIT 50');
if ($stmt) { $stmt->execute(); $res = $stmt->get_result(); while ($r = $res->fetch_assoc()) $rows[] = $r; $stmt->close(); }
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Tracking Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/header.php'; ?>
<div class="container my-4">
    <h3>Order Tracking</h3>
    <p>Use this page to add tracking numbers and status updates to orders.</p>
    <table class="table table-sm">
        <thead><tr><th>Order</th><th>Product</th><th>Price</th><th>Status</th><th>Email</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?php echo htmlspecialchars($r['id']); ?></td>
                <td><?php echo htmlspecialchars($r['product_title']); ?></td>
                <td><?php echo htmlspecialchars($r['price']); ?></td>
                <td><?php echo htmlspecialchars($r['status']); ?></td>
                <td><?php echo htmlspecialchars($r['email']); ?></td>
                <td><button class="btn btn-sm btn-outline-primary add-tracking" data-id="<?php echo $r['id']; ?>">Add</button></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal -->
<div class="modal fade" id="trackingModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Tracking</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="trackingForm">
            <input type="hidden" name="order_id" id="order_id" />
            <div class="mb-3">
                <label>Status</label>
                <input class="form-control" name="status" id="status" value="shipped" />
            </div>
            <div class="mb-3">
                <label>Tracking number</label>
                <input class="form-control" name="tracking_number" id="tracking_number" />
            </div>
            <div class="mb-3">
                <label>Carrier</label>
                <input class="form-control" name="carrier" id="carrier" />
            </div>
            <div class="mb-3">
                <label>Note</label>
                <textarea class="form-control" name="note" id="note"></textarea>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" id="saveTracking" class="btn btn-primary">Save</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function(){
    const bsModal = new bootstrap.Modal(document.getElementById('trackingModal'));
    document.querySelectorAll('.add-tracking').forEach(btn => btn.addEventListener('click', function(){
        const id = this.getAttribute('data-id');
        document.getElementById('order_id').value = id;
        document.getElementById('status').value = 'shipped';
        document.getElementById('tracking_number').value = '';
        document.getElementById('carrier').value = '';
        document.getElementById('note').value = '';
        bsModal.show();
    }));

    document.getElementById('saveTracking').addEventListener('click', function(){
        const form = document.getElementById('trackingForm');
        const data = new FormData(form);
        fetch('/iwalewa/trans/update_tracking.php', { method: 'POST', body: data, credentials: 'same-origin' })
            .then(r => r.json())
            .then(j => {
                if (j && j.success) {
                    alert('Saved');
                    location.reload();
                } else {
                    alert('Error: ' + (j.error || 'unknown'));
                }
            })
            .catch(e => alert('Network error'));
    });
})();
</script>
</body>
</html>
