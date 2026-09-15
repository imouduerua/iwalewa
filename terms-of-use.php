<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="robots" content="noindex, nofollow">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Terms of Use | Iwalewa</title>
  <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">

   <style>
    body { font-family: 'Commissioner', Arial, sans-serif; background: #f8f8f8; }
    .terms-container { background: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.07); padding: 32px; max-width: 900px; margin: 40px auto; }
    h1, h2, h3 { color: #7c1c2a; }
    ul { margin-bottom: 1.5rem; }
  </style>
</head>
<body>
  <?php include 'components/header.php'; ?>
  <?php include 'components/offcanvas_sm.php'?>
  <div class="terms-container">
    <h1 class="mb-4">Terms of Use</h1>
    <p>Welcome to Iwalewa. By accessing or using our website, you agree to be bound by these Terms of Use. Please read them carefully.</p>
    <div style="background: #f0f0f0; padding: 15px; border-left: 4px solid #7c1c2a; margin-bottom: 25px; border-radius: 4px;">
      <p style="margin: 0; font-size: 0.95rem;">
        <strong>Related Documents:</strong> 
        <a href="/privacy-policy" style="color: #7c1c2a; text-decoration: none; font-weight: bold;">Privacy Policy</a> | 
        <a href="/disclaimer" style="color: #7c1c2a; text-decoration: none; font-weight: bold;">Disclaimer</a>
      </p>
    </div>
    <h2>1. Acceptance of Terms</h2>
    <p>By using this site, you agree to comply with and be legally bound by these terms, whether or not you become a registered user.</p>
    <h2>2. User Accounts</h2>
    <ul>
      <li>You must provide accurate and complete information when creating an account.</li>
      <li>You are responsible for maintaining the confidentiality of your account and password.</li>
      <li>You agree to notify us immediately of any unauthorized use of your account.</li>
    </ul>
    <h2>3. Purchases & Payments</h2>
    <ul>
      <li>All purchases are subject to our acceptance and product availability.</li>
      <li>Prices and availability are subject to change without notice.</li>
      <li>Payments must be made through the methods provided on the site.</li>
    </ul>
    <h2>4. Intellectual Property</h2>
    <ul>
      <li>All content, images, and materials on Iwalewa are protected by copyright and intellectual property laws.</li>
      <li>You may not use, reproduce, or distribute any content without our written permission.</li>
    </ul>
    <h2>5. User Conduct</h2>
    <ul>
      <li>You agree not to use the site for any unlawful or prohibited purpose.</li>
      <li>You may not post or transmit any content that is offensive, defamatory, or infringes on others' rights.</li>
    </ul>
    <h2>6. Limitation of Liability</h2>
    <p>Iwalewa is not liable for any indirect, incidental, or consequential damages arising from your use of the site.</p>
    <h2>7. Changes to Terms</h2>
    <p>We reserve the right to update these terms at any time. Continued use of the site constitutes acceptance of the new terms.</p>
    <h2>8. Contact</h2>
    <p>If you have any questions about these Terms of Use, please contact us at <a href="mailto:support@iwalewagallery.com">support@iwalewagallery.com</a> .</p>
    <hr>
    <p class="text-muted small">Last updated: Oct. 21, 2025</p>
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
