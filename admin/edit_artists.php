
<?php
require_once '../db/connection.php';
require_once 'config_cloudinary.php';
// Initialize variables
$artist = [];
$errors = [];

// Check if product ID exists
if (!isset($_GET['id'])) {
    header("Location: artistsa");
    exit;
}

// Fetch existing product data
$artist_id = $connect->real_escape_string($_GET['id']);
$result = $connect->query("SELECT * FROM artists WHERE id = $artist_id");
$artist = $result->fetch_assoc();

if (!$artist) {
    header("Location: artistsa.php?error=artist not found");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    $name = $_POST['name'] ?? '';
    $country = $_POST['country'] ?? '';
    $about = $_POST['about'] ?? '';
    // Image upload handling (Cloudinary)
    $image_name = $artist['image']; // Keep existing image by default
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // Upload new image to Cloudinary
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $detected_type = mime_content_type($_FILES['image']['tmp_name']);
        if (!in_array($detected_type, $allowed_types)) {
            $errors[] = "Only JPG, PNG, and GIF files are allowed.";
        } else {
            try {
                $uploadResult = $cloudinary->uploadApi()->upload($_FILES['image']['tmp_name'], [
                    'folder' => 'iwalewa/artists',
                    'resource_type' => 'image',
                    'quality' => 'auto',
                    'format' => 'auto',
                    'width' => 800,
                    'height' => 800,
                    'crop' => 'limit'
                ]);
                $image_name = $uploadResult['secure_url'] ?? $artist['image'];
            } catch (Exception $e) {
                $errors[] = "Cloudinary upload failed: " . $e->getMessage();
            }
        }
    }

    // Update database if no errors
   if (empty($errors)) {
    try {
        $stmt = $connect->prepare("
            UPDATE artists 
            SET name = ?,
                country = ?,
                about = ?,
                image = ?
            WHERE id = ?
        ");
        
        $stmt->bind_param("ssssi", 
            $name, 
            $country, 
            $about,
            $image_name,
            $artist_id
        );
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Artist updated successfully!";
            header("Location: artistsa");
            exit;
        }
    } catch (mysqli_sql_exception $e) {
        $errors[] = "Database error: " . $e->getMessage();
    }
}
}
// Now safe to include header (after all header() calls)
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
<div class="container-fluid">
    <div class="card shadow">
    <?php require_once '../admin/sidebar.php'; ?>
        <div class="card-header bg-white">
            <h4>Edit Artists</h4>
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
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Artists Name</label>
                        <input type="text" name="name" class="form-control" 
                               value="<?= htmlspecialchars($artist['name']) ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Country</label>
                        <select name="country" class="form-control" required>
                            <option value="">Select country</option>
                            <?php
                            $countries = [
                                'Afghanistan','Albania','Algeria','Andorra','Angola','Antigua and Barbuda','Argentina','Armenia','Australia','Austria','Azerbaijan',
                                'Bahamas','Bahrain','Bangladesh','Barbados','Belarus','Belgium','Belize','Benin','Bhutan','Bolivia','Bosnia and Herzegovina','Botswana','Brazil','Brunei','Bulgaria','Burkina Faso','Burundi',
                                'Cabo Verde','Cambodia','Cameroon','Canada','Central African Republic','Chad','Chile','China','Colombia','Comoros','Congo, Democratic Republic of the','Congo, Republic of the','Costa Rica','Cote d\'Ivoire','Croatia','Cuba','Cyprus','Czech Republic',
                                'Denmark','Djibouti','Dominica','Dominican Republic',
                                'Ecuador','Egypt','El Salvador','Equatorial Guinea','Eritrea','Estonia','Eswatini','Ethiopia',
                                'Fiji','Finland','France',
                                'Gabon','Gambia','Georgia','Germany','Ghana','Greece','Grenada','Guatemala','Guinea','Guinea-Bissau','Guyana',
                                'Haiti','Honduras','Hungary',
                                'Iceland','India','Indonesia','Iran','Iraq','Ireland','Israel','Italy',
                                'Jamaica','Japan','Jordan',
                                'Kazakhstan','Kenya','Kiribati','Korea, North','Korea, South','Kosovo','Kuwait','Kyrgyzstan',
                                'Laos','Latvia','Lebanon','Lesotho','Liberia','Libya','Liechtenstein','Lithuania','Luxembourg',
                                'Madagascar','Malawi','Malaysia','Maldives','Mali','Malta','Marshall Islands','Mauritania','Mauritius','Mexico','Micronesia','Moldova','Monaco','Mongolia','Montenegro','Morocco','Mozambique','Myanmar (Burma)',
                                'Namibia','Nauru','Nepal','Netherlands','New Zealand','Nicaragua','Niger','Nigeria','North Macedonia','Norway',
                                'Oman',
                                'Pakistan','Palau','Palestine','Panama','Papua New Guinea','Paraguay','Peru','Philippines','Poland','Portugal',
                                'Qatar',
                                'Romania','Russia','Rwanda',
                                'Saint Kitts and Nevis','Saint Lucia','Saint Vincent and the Grenadines','Samoa','San Marino','Sao Tome and Principe','Saudi Arabia','Senegal','Serbia','Seychelles','Sierra Leone','Singapore','Slovakia','Slovenia','Solomon Islands','Somalia','South Africa','South Sudan','Spain','Sri Lanka','Sudan','Suriname','Sweden','Switzerland','Syria',
                                'Taiwan','Tajikistan','Tanzania','Thailand','Timor-Leste','Togo','Tonga','Trinidad and Tobago','Tunisia','Turkey','Turkmenistan','Tuvalu',
                                'Uganda','Ukraine','United Arab Emirates','United Kingdom','United States','Uruguay','Uzbekistan',
                                'Vanuatu','Vatican City','Venezuela','Vietnam',
                                'Yemen',
                                'Zambia','Zimbabwe'
                            ];
                            foreach ($countries as $countryOption) {
                                $selected = ($artist['country'] ?? '') === $countryOption ? 'selected' : '';
                                echo "<option value=\"$countryOption\" $selected>$countryOption</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">About</label>
                    <textarea name="about" class="form-control" rows="3"><?= 
                        htmlspecialchars($artist['about']) 
                    ?></textarea>
                </div>
                
                <div class="row">
                    <div class="mb-3 col-md-6">
                    <label class="form-label">Artist Image</label>
                    <?php if (!empty($artist['image'])): ?>
                        <div class="mb-2">
                            <?php
                            $imgSrc = (strpos($artist['image'], 'http') === 0)
                                ? $artist['image']
                                : '../uploads/' . htmlspecialchars($artist['image']);
                            ?>
                            <img src="<?= $imgSrc ?>" width="100" class="img-thumbnail">
                            <div class="form-text">Current image</div>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Update Product</button>
                <a href="artista" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

<?php require_once '../admin/footer.php'; ?>
<!-- Similar form to create.php but with existing values -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>