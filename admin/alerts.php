<?php
// admin/alerts.php
session_start();
include '../db/connection.php';

// Security check (uncomment if needed)
// if (!isset($_SESSION['admin_logged_in'])) {
//     header('Location: login.php');
//     exit;
// }

include 'header.php';
?>

<?php include 'sidebar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Alerts | Iwalewa Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container-fluid">
<div class="container py-4">
    <h2 class="mb-4">Order Alerts</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Error Message</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $result = $connect->query("SELECT * FROM orders ORDER BY created_at DESC");
            while ($row = $result->fetch_assoc()):
            ?>
                <tr class="<?php echo $row['status']==='failed' ? 'table-danger' : 'table-success'; ?>">
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['product_title']); ?></td>
                    <td><?php echo htmlspecialchars($row['price']); ?></td>
                    <td><span class="badge <?php echo $row['status']==='failed' ? 'bg-danger' : 'bg-success'; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                    <td><?php echo htmlspecialchars($row['error_message']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
