<?php
session_start();
require_once '../db/connection.php';
require_once '../admin/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard/Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="components/mystyles.css">
</head>
<body class="container-fluid" style="font-family: 'Commissioner';">
<?php 
// Fetch products using MySQLi
$result = $connect->query("SELECT * FROM artworks ORDER BY currenttime DESC");
?>
<?php require_once '../admin/sidebar.php'; ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Product Management</h2>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-secondary" id="downloadPdfBtn" title="Download as PDF">
                <i class="fas fa-file-pdf"></i> Download PDF
            </button>
            <a href="create_products" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Product
            </a>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive" id="pdfContent">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Artist</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        function getProductImagePath($img) {
                            if (!empty($img) && (strpos($img, 'http://') === 0 || strpos($img, 'https://') === 0)) {
                                return $img;
                            } elseif (!empty($img) && file_exists(__DIR__ . '/../uploads/' . $img)) {
                                return '../uploads/' . $img;
                            } else {
                                return '../images/placeholder.jpg';
                            }
                        }
                        while ($product = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $product['id'] ?></td>
                            <td>
                                <?php if (!empty($product['image'])): ?>
                                <img src="<?= htmlspecialchars(getProductImagePath($product['image'])) ?>" 
                                     width="50" class="img-thumbnail">
                                <?php else: ?>
                                <div class="bg-light p-2" style="width:50px;height:50px;"></div>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($product['title']) ?></td>
                            <td><?= htmlspecialchars($product['artist']) ?></td>
                            <td>$<?= number_format($product['price'], 2) ?></td>
                            <td>
                                <span class="badge bg-<?= $product['stock'] > 0 ? 'success' : 'danger' ?>">
                                    <?= $product['stock'] ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?= ($product['is_sold'] ?? 0) ? 'danger' : 'success' ?>">
                                    <?= ($product['is_sold'] ?? 0) ? 'SOLD' : 'Available' ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit?id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="toggleSold(<?= $product['id'] ?>, <?= ($product['is_sold'] ?? 0) ? 0 : 1 ?>)" 
                                        class="btn btn-sm btn-outline-<?= ($product['is_sold'] ?? 0) ? 'success' : 'warning' ?>" title="Toggle Sold Status">
                                    <i class="fas fa-<?= ($product['is_sold'] ?? 0) ? 'check-circle' : 'times-circle' ?>"></i>
                                </button>
                                <button onclick="confirmDelete(<?= $product['id'] ?>)" 
                                        class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(id) {
    if (confirm('Delete this product permanently?')) {
        window.location.href = `delete.php?id=${id}`;
    }
}

function toggleSold(id, newStatus) {
    fetch('toggle_sold.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${id}&is_sold=${newStatus}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(err => alert('Error: ' + err));
}

// Download PDF functionality - using browser print
document.getElementById('downloadPdfBtn').addEventListener('click', function() {
    // Create a new window for printing
    const printWindow = window.open('', '', 'height=600,width=800');
    printWindow.document.write('<html><head><title>Products Report</title>');
    printWindow.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">');
    printWindow.document.write('<style>body { font-family: Arial, sans-serif; padding: 20px; } table { border-collapse: collapse; width: 100%; } th, td { border: 1px solid #ddd; padding: 8px; text-align: left; } th { background-color: #f2f2f2; } .product-img { max-width: 80px; max-height: 80px; }</style>');
    printWindow.document.write('</head><body>');
    printWindow.document.write('<h2>Product Management Report</h2>');
    printWindow.document.write('<p>Generated: ' + new Date().toLocaleString() + '</p>');
    
    // Get the table and remove action buttons
    const table = document.querySelector('#pdfContent table').cloneNode(true);
    const actionHeaders = table.querySelectorAll('th');
    actionHeaders[actionHeaders.length - 1].remove();
    
    const actionCells = table.querySelectorAll('td:last-child');
    actionCells.forEach(cell => cell.remove());
    
    // Keep images visible
    const imgCells = table.querySelectorAll('td:nth-child(2)');
    imgCells.forEach(cell => {
        const img = cell.querySelector('img');
        if (img) {
            img.className = 'product-img';
            img.style.maxWidth = '80px';
            img.style.maxHeight = '80px';
        } else {
            const emptyDiv = cell.querySelector('div');
            if (emptyDiv) {
                emptyDiv.textContent = '[No Image]';
            }
        }
    });
    
    printWindow.document.write(table.outerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    
    // Print after content loads
    setTimeout(function() {
        printWindow.print();
    }, 500);
});
</script>


<script>
    // Delete with AJAX
function deleteProduct(id) {
    if (confirm('Delete this product?')) {
        fetch(`delete.php?id=${id}`, { method: 'POST' })
            .then(() => window.location.reload());
    }
}

// Form submission with AJAX
document.querySelectorAll('.product-form').forEach(form => {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        
        const response = await fetch(form.action, {
            method: 'POST',
            body: formData
        });
        
        if (response.ok) window.location.href = 'dashboarda';
    });
});
</script>
<?php require_once '../admin/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>