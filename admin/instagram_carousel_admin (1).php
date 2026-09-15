<?php
// admin/instagram_carousel_admin.php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: logina.php');
    exit();
}


$carouselFile = __DIR__ . '/../carousel_instagram.json';
$message = '';


// Handle single upload + link + alt form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_slide'])) {
    $uploadDir = __DIR__ . '/../uploads/';
    $imgPath = '';
    if (!empty($_FILES['upload_file']['name'])) {
        $name = $_FILES['upload_file']['name'];
        $tmpName = $_FILES['upload_file']['tmp_name'];
        $error = $_FILES['upload_file']['error'];
        if ($error === UPLOAD_ERR_OK && is_uploaded_file($tmpName)) {
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','mp4','webm','mov'];
            if (in_array($ext, $allowed)) {
                $base = preg_replace('/[^a-zA-Z0-9-_\.]/','_', pathinfo($name, PATHINFO_FILENAME));
                $newName = $base . '_' . time() . '.' . $ext;
                $dest = $uploadDir . $newName;
                if (move_uploaded_file($tmpName, $dest)) {
                    $imgPath = 'uploads/' . $newName;
                    $message .= "<div class='alert alert-success'>Uploaded: $imgPath</div>";
                } else {
                    $message .= "<div class='alert alert-danger'>Failed to upload $name</div>";
                }
            } else {
                $message .= "<div class='alert alert-danger'>File type not allowed: $name</div>";
            }
        }
    }
    $link = trim($_POST['insta_link'] ?? '');
    $alt = trim($_POST['alt_text'] ?? '');
    if ($imgPath && $link) {
        // Add to carousel JSON
        $carousel = [];
        if (file_exists($carouselFile)) {
            $carousel = json_decode(file_get_contents($carouselFile), true) ?: [];
        }
        $carousel[] = [
            'img' => $imgPath,
            'link' => $link,
            'alt' => $alt ?: 'Instagram post'
        ];
        file_put_contents($carouselFile, json_encode($carousel, JSON_PRETTY_PRINT));
        $message .= '<div class="alert alert-success">Slide added to carousel!</div>';
    } elseif (!$imgPath && $link) {
        $message .= '<div class="alert alert-danger">Please upload a file.</div>';
    } elseif ($imgPath && !$link) {
        $message .= '<div class="alert alert-danger">Please enter an Instagram link.</div>';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_carousel'])) {
    $posts = [];
    if (isset($_POST['carousel']) && is_array($_POST['carousel'])) {
        foreach ($_POST['carousel'] as $item) {
            $img = trim($item['img'] ?? '');
            $link = trim($item['link'] ?? '');
            $alt = trim($item['alt'] ?? '');
            if ($img && $link) {
                $posts[] = [
                    'img' => $img,
                    'link' => $link,
                    'alt' => $alt ?: 'Instagram post'
                ];
            }
        }
    }
    file_put_contents($carouselFile, json_encode($posts, JSON_PRETTY_PRINT));
    $message .= '<div class="alert alert-success">Carousel updated successfully!</div>';
}

// Load current carousel data
$carousel = [];
if (file_exists($carouselFile)) {
    $carousel = json_decode(file_get_contents($carouselFile), true) ?: [];
    $carousel = array_reverse($carousel); // Show latest first
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Instagram Carousel Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
<style>
.carousel-preview-hover:hover {
    box-shadow: 0 0 0 4px #a14be7, 0 2px 16px rgba(0,0,0,0.15);
    transform: scale(1.04);
    transition: box-shadow 0.2s, transform 0.2s;
    z-index: 2;
    position: relative;
}
.carousel-preview-hover {
    transition: box-shadow 0.2s, transform 0.2s;
    border-radius: 8px;
}
</style>
<?php require_once '../admin/header.php';?>

<?php require_once '../admin/sidebar.php';?>
    <h2>Update Instagram Carousel</h2>
    <?php if ($message): ?>
        <div class="alert alert-success"> <?= htmlspecialchars($message) ?> </div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="upload_file" class="form-label">Upload image/video</label>
                <input type="file" name="upload_file" id="upload_file" class="form-control" accept=".jpg,.jpeg,.png,.gif,.mp4,.webm,.mov" required>
            </div>
            <div class="col-md-5">
                <label for="insta_link" class="form-label">Instagram post link</label>
                <input type="text" name="insta_link" id="insta_link" class="form-control" placeholder="Instagram post link" required>
            </div>
            <div class="col-md-2">
                <label for="alt_text" class="form-label">Alt text</label>
                <input type="text" name="alt_text" id="alt_text" class="form-control" placeholder="Alt text">
            </div>
            <div class="col-md-1">
                <button type="submit" name="add_slide" class="btn btn-success">Add</button>
            </div>
        </div>
    </form>

    <form method="post">
        <div id="carousel-items">
            <?php foreach ($carousel as $i => $item): ?>
                <div class="row mb-3 carousel-item-row">
                    <div class="col-md-4">
                        <div class="mb-2">
                        <?php
                            $img = $item['img'];
                            $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
                            if (in_array($ext, ['mp4','webm','mov'])) {
                                echo '<video src="' . htmlspecialchars($img) . '" style="max-width:100%;max-height:120px;" controls muted autoplay loop class="carousel-preview-hover"></video>';
                            } elseif (in_array($ext, ['jpg','jpeg','png','gif'])) {
                                echo '<img src="' . htmlspecialchars($img) . '" style="max-width:100%;max-height:120px;" alt="preview" class="carousel-preview-hover">';
                            }
                        ?>
                        </div>
                        <input type="text" name="carousel[<?= $i ?>][img]" class="form-control" placeholder="Image path (uploads/...)" value="<?= htmlspecialchars($item['img']) ?>" required>
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="carousel[<?= $i ?>][link]" class="form-control" placeholder="Instagram post link" value="<?= htmlspecialchars($item['link']) ?>" required>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="carousel[<?= $i ?>][alt]" class="form-control" placeholder="Alt text" value="<?= htmlspecialchars($item['alt']) ?>">
                    </div>
                    <div class="col-md-1 d-flex align-items-center">
                        <button type="button" class="btn btn-danger btn-sm remove-item">&times;</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="btn btn-secondary mb-3" id="add-item">Add Slide</button>
        <br>
        <button type="submit" name="save_carousel" class="btn btn-primary">Save Carousel</button>
    </form>
    <script>
    document.getElementById('add-item').onclick = function() {
        var idx = document.querySelectorAll('.carousel-item-row').length;
        var row = document.createElement('div');
        row.className = 'row mb-3 carousel-item-row';
        row.innerHTML = `
            <div class="col-md-4">
                <input type="text" name="carousel[${idx}][img]" class="form-control" placeholder="Image path (uploads/...)" required>
            </div>
            <div class="col-md-5">
                <input type="text" name="carousel[${idx}][link]" class="form-control" placeholder="Instagram post link" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="carousel[${idx}][alt]" class="form-control" placeholder="Alt text">
            </div>
            <div class="col-md-1 d-flex align-items-center">
                <button type="button" class="btn btn-danger btn-sm remove-item">&times;</button>
            </div>
        `;
        document.getElementById('carousel-items').appendChild(row);
    };
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item')) {
            e.target.closest('.carousel-item-row').remove();
        }
    });
    </script>
</body>
</html>
