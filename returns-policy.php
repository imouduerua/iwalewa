<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="robots" content="noindex, nofollow">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Returns & Refund Policy | Iwalewa</title>
  <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
  <style>
    body { font-family: 'Commissioner', Arial, sans-serif; background: #f8f8f8; }
    .policy-container { background: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.07); padding: 32px; max-width: 900px; margin: 40px auto; }
    h1, h2, h3 { color: #7c1c2a; }
    ul { margin-bottom: 1.2rem; }
    .muted-small { font-size: 0.9rem; color: #6c6c6c; }
  </style>
   <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">
    
</head>
<body>
  <?php include 'components/header.php'; ?>
  <?php include 'components/offcanvas_sm.php'; ?>
  <div class="policy-container">
    <h1 class="mb-3">Returns & Refund Policy</h1>
    <p>At Iwalewa, we want you to be delighted with your purchase. If for any reason you are not satisfied, this Returns & Refund Policy explains how returns, exchanges and refunds are handled.</p>

    <h2>1. Eligibility for Returns</h2>
    <ul>
      <li>Returns are accepted within 14 days of delivery for most artworks and products, unless otherwise specified on the product page.</li>
      <li>Items must be returned in the same condition as received — unworn, unaltered, and with original packaging where applicable.</li>
      <li>Custom-made, made-to-order, or commissioned artworks are not eligible for returns unless they arrive damaged or defective.</li>
    </ul>

    <h2>2. How to Request a Return</h2>
    <ol>
      <li>Contact our support team at <a href="mailto:support@iwalewagallery.com">support@iwalewagallery.com</a> within 14 days of delivery and include your order number, a brief reason, and photos if the item is damaged.</li>
      <li>Our customer care team will review your request and provide a returns authorization and instructions for shipping.</li>
      <li>We recommend using tracked, insured shipping when returning items; Iwalewa is not responsible for returns lost in transit unless otherwise agreed.</li>
    </ol>

    <h2>3. Condition of Returned Items</h2>
    <ul>
      <li>All returned items must be in their original condition. We reserve the right to refuse a return if the item shows signs of damage not caused during shipping.</li>
      <li>For framed artworks, please ensure the frame and glazing are undamaged and packaged securely.</li>
    </ul>

    <h2>4. Refunds & Exchanges</h2>
    <ul>
      <li>Once your return is received and inspected, we will notify you of the approval or rejection of your refund.</li>
      <li>Approved refunds will be processed within 7–14 business days to the original payment method. Processing times depend on your bank or payment provider.</li>
      <li>If you prefer an exchange (same item, different size or variant where available), we will advise on availability and any price differences.</li>
    </ul>

    <h2>5. Damaged or Faulty Items</h2>
    <ul>
      <li>If an item arrives damaged or faulty, contact us immediately with photos. We will arrange a replacement or full refund depending on availability and your preference.</li>
      <li>Do not dispose of damaged items until advised by our support team, as we may request additional photos or return for inspection.</li>
    </ul>

    <h2>6. Return Shipping Costs</h2>
    <ul>
      <li>Unless the return is due to our error (wrong item shipped, damaged on arrival), return shipping costs are the responsibility of the customer.</li>
      <li>We may offer a prepaid return label in certain circumstances; our customer service will confirm this when processing your request.</li>
    </ul>

    <h2>7. International Returns</h2>
    <ul>
      <li>International customers are responsible for return shipping and any customs duties or taxes associated with returning an item.</li>
      <li>Please check local regulations for returns and duties before shipping items internationally.</li>
    </ul>

    <h2>8. Non-Returnable Items</h2>
    <ul>
      <li>Gift cards, downloadable products, and custom commissions are not eligible for return unless faulty.</li>
    </ul>

    <h2>9. Cancelling or Changing an Order</h2>
    <p>If you need to cancel or amend an order, contact us as soon as possible. We will attempt to stop or amend the order prior to dispatch, but cannot guarantee changes once processing has started.</p>

    <h2>10. Contact Us</h2>
    <p>If you have any questions about returns or refunds, please contact our Customer Care team at <a href="mailto:support@iwalewagallery.com">support@iwalewagallery.com</a>.</p>

    <hr>
    <p class="muted-small">Last updated: October 23, 2025</p>
  </div>
  <?php include 'components/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

 <script>
        document.getElementById('itemsPerPage').addEventListener('change', function() {
            const itemsPerPage = this.value;
            window.location.href = `?page=1&per_page=${itemsPerPage}`;
        });
    </script>


<script>
  // Enable mobile click toggle for dropdowns
  document.addEventListener('DOMContentLoaded', function () {
    const dropdowns = document.querySelectorAll('.nav-item.dropdown');

    dropdowns.forEach(dropdown => {
      const toggleLink = dropdown.querySelector('.dropdown-toggle');

      toggleLink.addEventListener('click', function (e) {
        const isMobile = window.innerWidth < 992;
        if (isMobile) {
          e.preventDefault();
          const dropdownMenu = dropdown.querySelector('.dropdown-menu');
          dropdownMenu.classList.toggle('show');
        }
      });

      // Close the dropdown if clicked outside
      document.addEventListener('click', function (e) {
        if (!dropdown.contains(e.target)) {
          const menu = dropdown.querySelector('.dropdown-menu');
          menu.classList.remove('show');
        }
      });
    });
  });
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize offcanvas
    const offcanvas = new bootstrap.Offcanvas(document.getElementById('offcanvasWithBothOptions'));
    
    // Initialize accordion
    const accordion = new bootstrap.Collapse(document.getElementById('collapseOne'), {
        toggle: false
    });
    
    // Close all other accordion items when one opens
    document.querySelectorAll('.accordion-button').forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-bs-target');
            const targetCollapse = document.querySelector(targetId);
            const bsCollapse = new bootstrap.Collapse(targetCollapse, {
                toggle: true
            });
        });
    });
});
</script>

  <script type="text/javascript">
    const D= new Date();
    document.getElementById("demo").innerHTML= D.getFullYear();
  </script>
</body>
</html>
