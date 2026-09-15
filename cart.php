<?php
session_start();
require_once(__DIR__ . '/db/connection.php');

// Get user_id from session or 'guest'
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'guest';

// Fetch cart items for this user from the database
$sql = "SELECT c.*, c.price AS cart_price, a.image AS artwork_image FROM cart c LEFT JOIN artworks a ON c.product_id = a.id WHERE c.user_id = ? ORDER BY c.id DESC";
$stmt = $connect->prepare($sql);
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$cart = [];
while ($row = $result->fetch_assoc()) {
    $cart[] = $row;
}
$stmt->close();

function format_price($price) {
    // If price is empty, return $0.00
    if (!$price) return '$0.00';
    // Always treat price as the actual value (no division)
    if (ctype_digit($price)) {
        $num = (int)$price;
    } else {
        // fallback: remove non-numeric, non-dot, non-minus
        $clean = preg_replace('/[^\d.\-]/', '', $price);
        $num = (float)$clean;
    }
    return '$' . number_format($num, 2);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="robots" content="noindex, nofollow">
    <meta charset="UTF-8">
    <title  style="background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text; text-decoration: underline;">Your Cart</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/carousel/carousel.thumbs.css"/>
  
    <style>
        .cart-img { width: 60px; height: 60px; object-fit: cover; }
    </style>

</head>
<body class="bg-light">
    <header>
   <!--HEADER TAG-->
   <?php include 'components/header.php';?>
    <?php include 'components/offcanvas_sm.php';?>
  </header>
  
  <div class="container" style="margin-top: -40px;">
    <h2 class="mb-4"  style="background: linear-gradient(red, purple); -webkit-text-fill-color: transparent; -webkit-background-clip: text; background-clip: text; text-decoration: underline;">Your Cart</h2>
    <?php if (empty($cart)): ?>
        <div class="alert alert-info">Your cart is empty.</div>
    <?php else: ?>
        <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Artist</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($cart as $item): ?>
                <tr>
                    <td>
                        <?php
                        // Use the 'image' field as a direct URL if present, otherwise fallback to artwork_image or a placeholder
                        $img_url = $item['image'] ?? $item['artwork_image'] ?? '';
                        if (empty($img_url)) {
                            $img_url = 'https://via.placeholder.com/60x60?text=No+Image';
                        }
                        ?>
                        <img src="<?php echo htmlspecialchars($img_url); ?>" class="cart-img rounded">
                    </td>
                    <td><?php echo htmlspecialchars($item['title'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($item['artist'] ?? ''); ?></td>
                    <td><?php echo format_price($item['cart_price'] ?? 0); ?></td>
                    <td><p>1</p></td>
                    <td>
                        <a href="trans/payment?id=<?php echo urlencode($item['product_id']); ?>" class="btn btn-sm border-danger me-1">Pay Now</a>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="remove_id" value="<?php echo $item['id']; ?>">
                            <button class="btn btn-sm btn-danger">Remove</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php 
        // Calculate subtotal server-side
        $subtotal = 0;
        foreach ($cart as $item) {
            $price = isset($item['cart_price']) ? (float)$item['cart_price'] : 0;
            $subtotal += $price;
        }
        ?>
        <div class="d-flex justify-content-end align-items-center mb-3">
            <strong class="me-2">Subtotal:</strong>
            <span class="fw-bold text-success"><?php echo format_price($subtotal); ?></span>
        </div>
        <div class="text-end">
            <a href="trans/payment" class="btn border-danger">Proceed to Checkout</a>
        </div>
    <?php endif; ?>
</div>
<?php
// Handle remove
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_id'])) {
    $remove_id = (int)$_POST['remove_id'];
    $del = $connect->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $del->bind_param("is", $remove_id, $user_id);
    $del->execute();
    $del->close();
    header('Location: cart.php');
    exit;
}
?>








<footer>
  <!--FOOTER TAG-->
<?php include 'components/footer.php';?>
</footer>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Enable mobile click toggle for dropdowns
document.addEventListener("DOMContentLoaded", function () {
  const dropdowns = document.querySelectorAll(".nav-item.dropdown");  

  dropdowns.forEach((dropdown) => {
    const toggleLink = dropdown.querySelector(".dropdown-toggle");

    toggleLink.addEventListener("click", function (e) {
      const isMobile = window.innerWidth < 992;
      if (isMobile) {
        e.preventDefault();
        const dropdownMenu = dropdown.querySelector(".dropdown-menu");
        dropdownMenu.classList.toggle("show");
      }
    });

    // Close the dropdown if clicked outside
    document.addEventListener("click", function (e) {
      if (!dropdown.contains(e.target)) {
        const menu = dropdown.querySelector(".dropdown-menu");
        menu.classList.remove("show");
      }
    });
  });
});

</script>
<script type="text/javascript">
  const D= new Date(); document.getElementById("demo").innerHTML=
  D.getFullYear();
</script>
</body>
</html>
