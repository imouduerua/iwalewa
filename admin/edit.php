<?php 
require_once '../db/connection.php';
require_once 'config_cloudinary.php';
// Initialize variables
$product = [];
$errors = [];

// Check if product ID exists
if (!isset($_GET['id'])) {
    header("Location: producta");
    exit;
}

// Fetch existing product data
$product_id = $connect->real_escape_string($_GET['id']);
$result = $connect->query("SELECT * FROM artworks WHERE id = $product_id");
$product = $result->fetch_assoc();

if (!$product) {
    header("Location: producta.php?error=Product not found");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $is_sold = isset($_POST['is_sold']) ? 1 : 0;
    
    // Image upload handling (Cloudinary)
    $image_name = $product['image']; // Keep existing image by default
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $detected_type = mime_content_type($_FILES['image']['tmp_name']);
        if (!in_array($detected_type, $allowed_types)) {
            $errors[] = "Only JPG, PNG, and GIF files are allowed.";
        } else {
            try {
                $uploadResult = $cloudinary->uploadApi()->upload($_FILES['image']['tmp_name'], [
                    'folder' => 'iwalewa/products',
                    'resource_type' => 'image'
                ]);
                $image_name = $uploadResult['secure_url'] ?? $product['image'];
            } catch (Exception $e) {
                $errors[] = "Cloudinary upload failed: " . $e->getMessage();
            }
        }
    }

    // Update database if no errors
   if (empty($errors)) {
    try {
        $stmt = $connect->prepare("
            UPDATE artworks 
            SET title = ?,
                description = ?,
                price = ?,
                stock = ?,
                image = ?,
                is_sold = ?
            WHERE id = ?
        ");
        
        $stmt->bind_param("ssdisii", 
            $name, 
            $description, 
            $price, 
            $stock, 
            $image_name,
            $is_sold,
            $product_id
        );
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Product updated successfully!";
            header("Location: producta");
            exit;
        }
    } catch (mysqli_sql_exception $e) {
        $errors[] = "Database error: " . $e->getMessage();
    }
}
}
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
<body style="font-family: 'Commissioner';">
<div class="container-fluid">
    <div class="card shadow">
    <?php require_once '../admin/sidebar.php'; ?>
        <div class="card-header bg-white">
            <h4>Edit Product</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error): ?>
                        <p class="mb-0"><?= $error ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" 
                           value="<?= htmlspecialchars($product['title']) ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?= 
                        htmlspecialchars($product['description']) 
                    ?></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price ($)</label>
                        <input type="number" name="price" step="0.01" class="form-control" 
                               value="<?= htmlspecialchars($product['price']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stock Quantity</label>
                        <input type="number" name="stock" class="form-control" 
                               value="<?= htmlspecialchars($product['stock']) ?>" required>
                    </div>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="is_sold" class="form-check-input" id="is_sold" 
                           <?= ($product['is_sold'] ?? 0) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_sold">
                        Mark as Sold
                    </label>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Product Image</label>
                    <?php if (!empty($product['image'])): ?>
                        <div class="mb-2">
                            <img src="<?= htmlspecialchars($product['image']) ?>" 
                                 width="100" class="img-thumbnail">
                            <div class="form-text">Current image</div>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="producta" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

<?php require_once '../admin/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>