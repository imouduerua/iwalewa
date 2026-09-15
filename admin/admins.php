<?php include '../db/connection.php'; ?>
<?php include '../admin/header.php'; ?>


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
    <div class="row">
        <?php include '../admin/sidebar.php'; ?>
        <div class="card border-0 shadow-sm">
  <div class="card-header bg-white d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Admin Management</h5>
    <a href="create_admin.php" class="btn btn-primary">
      <i class="fas fa-plus me-2"></i> Add new admin
    </a>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $result = $connect->query("SELECT id, full_name, email, role, status FROM admins ORDER BY id DESC");
          while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['full_name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><span class="badge bg-info"><?= htmlspecialchars($row['role']) ?></span></td>
            <td><span class="badge bg-<?= $row['status'] === 'Active' ? 'success' : 'warning' ?>"><?= htmlspecialchars($row['status']) ?></span></td>
            <td>
              <!-- Actions: Edit/Delete (implement as needed) -->
              <button class="btn btn-sm btn-outline-primary me-1" disabled title="Edit coming soon"><i class="fas fa-edit"></i></button>
              <button class="btn btn-sm btn-outline-danger" disabled title="Delete coming soon"><i class="fas fa-trash"></i></button>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    
    <!-- Pagination -->
    <nav>
      <ul class="pagination justify-content-center mt-4">
        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
        <li class="page-item active"><a class="page-link" href="#">1</a></li>
        <li class="page-item"><a class="page-link" href="#">2</a></li>
        <li class="page-item"><a class="page-link" href="#">3</a></li>
        <li class="page-item"><a class="page-link" href="#">Next</a></li>
      </ul>
    </nav>
  </div>
</div>

<!-- Add User Modal removed: now handled by create_admin.php page -->

<!-- Edit User Modal (Similar structure) --> 
    </div>
</div>

<?php include '../admin/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>