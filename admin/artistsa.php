<?php
session_start();
require_once '../db/connection.php';
require_once '../admin/header.php';
require_once '../admin/sidebar.php';
// First select all artists
$artists = $connect->query("SELECT * FROM artists ORDER BY currenttime DESC")->fetch_all(MYSQLI_ASSOC);
?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Artists Management</h2>
        <a href="create_artists" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Artist
        </a>
    </div>
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Artworks</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($artists as $artist): ?>
                        <tr>
                            <td><?= $artist['id'] ?></td>
                            <td>
                                <?php 
                                $img = $artist['image'] ?? '';
                                if (!empty($img)) {
                                    if (preg_match('/^https?:\/\//i', $img)) {
                                        $imgSrc = $img;
                                    } elseif (file_exists(__DIR__ . '/../uploads/' . $img)) {
                                        $imgSrc = 'uploads/' . htmlspecialchars($img);
                                    } else {
                                        $imgSrc = 'pics/placeholder.jpg';
                                    }
                                    echo '<img src="' . $imgSrc . '" width="50" class="img-thumbnail">';
                                } else {
                                    echo '<div class="bg-light p-2" style="width:50px;height:50px;"></div>';
                                }
                                ?>
                            </td>
                            <td><?= htmlspecialchars($artist['name']) ?></td>
                            <td>
                                <!-- You may want to add artwork count logic here -->
                            </td>
                            <td>
                                <a href="edit_artists?id=<?= urlencode($artist['id']) ?>" class="btn btn-sm btn-info ms-1">
                                    <i class="fas fa-paint-brush"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// Form submission with AJAX
document.querySelectorAll('.product-form').forEach(form => {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        
        const response = await fetch(form.action, {
            method: 'POST',
            body: formData
        });
        
        if (response.ok) window.location.href = 'index.php';
    });
});
</script>
<?php require_once '../admin/footer.php'; ?>