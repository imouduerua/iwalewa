<?php 
require_once '../db/connection.php';
require_once 'config_cloudinary.php';
// Handle POST logic and all header() calls BEFORE any output or includes
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $connect->prepare("SELECT * FROM artworks");
    $stmt->execute();
    $bring = $stmt->get_result();
    $title = null;
    while ($row = $bring->fetch_assoc()) {
        $title = $row['title'];
    }
    // Handle file upload to Cloudinary
    $imageName = null;
    if (isset($_FILES['image']) && $_FILES['image']['tmp_name']) {
        $uploadResult = $cloudinary->uploadApi()->upload($_FILES['image']['tmp_name'], [
            'folder' => 'iwalewa/products',
            'resource_type' => 'image',
            'quality' => 'auto',
            'format' => 'auto',
            'width' => 1200,
            'height' => 1200,
            'crop' => 'limit'
        ]);
        $imageName = $uploadResult['secure_url'] ?? null;
    }

    $imageName1 = null;
    if (isset($_FILES['image1']) && $_FILES['image1']['tmp_name']) {
        $uploadResult1 = $cloudinary->uploadApi()->upload($_FILES['image1']['tmp_name'], [
            'folder' => 'iwalewa/products',
            'resource_type' => 'image',
            'quality' => 'auto',
            'format' => 'auto',
            'width' => 1200,
            'height' => 1200,
            'crop' => 'limit'
        ]);
        $imageName1 = $uploadResult1['secure_url'] ?? null;
    }

    $imageName2 = null;
    if (isset($_FILES['image2']) && $_FILES['image2']['tmp_name']) {
        $uploadResult2 = $cloudinary->uploadApi()->upload($_FILES['image2']['tmp_name'], [
            'folder' => 'iwalewa/products',
            'resource_type' => 'image',
            'quality' => 'auto',
            'format' => 'auto',
            'width' => 1200,
            'height' => 1200,
            'crop' => 'limit'
        ]);
        $imageName2 = $uploadResult2['secure_url'] ?? null;
    }

    if ($title == $_POST['name']) {
        // Redirect with error query param (no output yet)
        header("Location: create_products.php?error=exists");
        exit;
    } else {
        // Lookup artist_id by artist name
        $artist_id = null;
        if (!empty($_POST['artist'])) {
            $artistName = trim($_POST['artist']);
            $artistStmt = $connect->prepare("SELECT id FROM artists WHERE name = ? LIMIT 1");
            $artistStmt->bind_param("s", $artistName);
            $artistStmt->execute();
            $artistRes = $artistStmt->get_result();
            if ($artistRow = $artistRes->fetch_assoc()) {
                $artist_id = $artistRow['id'];
            } else {
                // Redirect to create_artists.php with a message
                header("Location: create_artists.php?new_artist=" . urlencode($artistName));
                exit;
            }
        }
        // Insert into database with artist_id
        $stmt = $connect->prepare("
            INSERT INTO artworks (title, year, category, sub_category, des_category, description, price, stock, image, image1, image2, dimension, artist, artist_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "ssssssdisssssi",
            $_POST['name'],
            $_POST['year'],
            $_POST['category'],
            $_POST['sub_category'],
            $_POST['des_category'],
            $_POST['description'],
            $_POST['price'],
            $_POST['stock'],
            $imageName,
            $imageName1,
            $imageName2,
            $_POST['dimension'],
            $_POST['artist'],
            $artist_id
        );
        $stmt->execute();
        // Add notification for new product
        if (function_exists('addNotification')) {
            $productTitle = $_POST['name'];
            addNotification($connect, 'product', 'New product: ' . $productTitle);
        }

        header("Location: ../admin/producta");
        exit;
    }
}

require_once '../admin/header.php';
require_once '../admin/sidebar.php';
if (isset($_GET['error']) && $_GET['error'] === 'exists') {
  echo "
<!-- ALERT -->
<div class='modal fade' id='lowBalanceModal' tabindex='-1' aria-labelledby='lowBalanceLabel' aria-hidden='true'>
  <div class='modal-dialog'>
    <div class='modal-content'>
      <div class='modal-header bg-dark text-white'>
        <h5 class='modal-title' id='lowBalanceLabel'>Product already exists.❌</h5>
      </div>
      <div class='modal-body'>
        This product already exists. Please try a different name.
      </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-secondary' data-bs-dismiss='modal' id='okButton'>OK</button>
      </div>
    </div>
  </div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var myModal = new bootstrap.Modal(document.getElementById('lowBalanceModal'));
    myModal.show();
    document.getElementById('okButton').addEventListener('click', function () {
      window.location.href = 'create_products.php';
    });
  });
</script>
  ";
}
?>
<div class="accordion accordion-flush" id="accordionFlushExample">
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
        <b>PAINTINGS</b>
      </button>
    </h2>
    <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
        <div class="container-fluid">
    <div class="card shadow">
        <div class="card-header bg-white">
            <h4>Add New <span class="text-success">PAINTING</span> Product.</h4>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="container-fluid row mt-2">
                    <div class="col-md-3 mb-3">
                        <label for="country" class="form-label">Category</label>
                        <input type="hidden" name="category" value="Painting" class="form-control">
                        <select id="country" class="form-select purp" name="sub_category" required>
                            <option>...</option>
                            <option>Oil paintings</option>
                            <option>Arcrylic paintings </option>
                            <option>Pastel paint paintings</option>
                            <option>Water-color paintings</option>
                            <option>Mixed-media paintings</option>
                            <option>Charcoal paintings</option>
                            <option>Wooden-panels paintings</option>
                            <option>Threading</option>
                            <option>Ecthing</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Sub Category</label>
                        <input type="text" name="des_category" class="form-control" placeholder="Brief title description">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Year</label>
                        <input type="text" name="year" class="form-control" placeholder="...of production" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" accept="image/*" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Dimension</label>
                        <input type="text" name="dimension" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" placeholder="full product description" rows="3"></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price ($)</label>
                        <input type="number" name="price" step="0.01" class="form-control" value="6500" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stock Quantity</label>
                        <input type="number" name="stock" class="form-control" value="1" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                    <label class="form-label">Product Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label d-flex justify-content-between align-items-center">Artist Name
                            <a href="create_artists.php" target="_blank" class="btn btn-sm btn-outline-primary ms-2">+ Add New Artist</a>
                        </label>
                        <select name="artist" class="form-select" required>
                            <option value="">Select Artist</option>
                            <?php
                            $artistRes = $connect->query("SELECT name FROM artists WHERE name IS NOT NULL AND name != '' ORDER BY name ASC");
                            if ($artistRes && $artistRes->num_rows > 0) {
                                while ($row = $artistRes->fetch_assoc()) {
                                    $artistName = htmlspecialchars($row['name']);
                                    echo "<option value=\"$artistName\">$artistName</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <!-- Provisional images removed as requested -->
    
                <button type="submit" class="btn btn-primary">Save Product</button>
            </form>
        </div>
    </div>
</div>
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
        <b>SCULPTURES</b>
      </button>
    </h2>
    <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
        <div class="container-fluid">

        

        <div class="card shadow">
        <div class="card-header bg-white">
            <h4>Add New <span class="text-success">SCULPTURE</span> Product.</h4>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="container-fluid row mt-2">
                    <div class="col-md-3 mb-3">
                        <label for="country" class="form-label">Category</label>
                        <input type="hidden" name="category" value="Sculptures" class="form-control">
                        <select id="country" class="form-select purp" name="sub_category" required>
                            <option>...</option>
                            <option>Wood-carvings sculptures</option>
                            <option>Metals sculptures</option>
                            <option>Mixed-media sculptures</option>
                            <option>Ceramics sculptures</option>
                            <option>Bronze sculptures</option>
                            <option>Artique sculptures</option>
                            <option>Drift-wood sculptures</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Sub Category</label>
                        <input type="text" name="des_category" class="form-control" placeholder="Brief title description" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Year</label>
                        <input type="text" name="year" class="form-control" placeholder="...of production" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" accept="image/*" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Dimension</label>
                        <input type="text" name="dimension" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" placeholder="full product description" rows="3"></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price ($)</label>
                        <input type="number" name="price" step="0.01" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stock Quantity</label>
                        <input type="number" name="stock" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                    <label class="form-label">Product Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Artist Name</label>
                        <input type="text" name="artist" class="form-control" placeholder="(eg. Agho Prince Osagie)" required>
                    </div>
                </div>

                <!-- Provisional images removed as requested -->
    
                <button type="submit" class="btn btn-primary">Save Product</button>
            </form>
        </div>
    </div>
</div>
      </div>
    </div>
  </div>
</div>

<?php require_once '../admin/footer.php'; ?>
