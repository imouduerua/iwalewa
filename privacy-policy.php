<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="robots" content="noindex, nofollow">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Privacy Policy | Iwalewa</title>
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
    .privacy-container { background: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.07); padding: 32px; max-width: 900px; margin: 40px auto; }
    h1, h2, h3 { color: #7c1c2a; }
    ul { margin-bottom: 1.5rem; }
  </style>
</head>
<body>
  <?php include 'components/header.php'; ?>
  <?php include 'components/offcanvas_sm.php'?>
  <div class="privacy-container">
    <h1 class="mb-4">Privacy Policy</h1>
    <p>This Privacy Policy explains how Iwalewa collects, uses, and protects your personal information when you use our website.</p>
    <div style="background: #f0f0f0; padding: 15px; border-left: 4px solid #7c1c2a; margin-bottom: 25px; border-radius: 4px;">
      <p style="margin: 0; font-size: 0.95rem;">
        <strong>Related Documents:</strong> 
        <a href="/terms-of-use" style="color: #7c1c2a; text-decoration: none; font-weight: bold;">Terms of Use</a> | 
        <a href="/disclaimer" style="color: #7c1c2a; text-decoration: none; font-weight: bold;">Disclaimer</a>
      </p>
    </div>
    <h2>1. Information We Collect</h2>
    <ul>
      <li>Personal information you provide when registering or making a purchase (such as name, email, address).</li>
      <li>Information collected automatically, such as IP address, browser type, and usage data.</li>
    </ul>
    <h2>2. How We Use Your Information</h2>
    <ul>
      <li>To provide and improve our services.</li>
      <li>To process transactions and send order updates.</li>
      <li>To communicate with you about your account or our services.</li>
      <li>To comply with legal obligations.</li>
    </ul>
    <h2>3. Cookies & Tracking</h2>
    <ul>
      <li>We use cookies and similar technologies to enhance your experience and analyze site usage.</li>
      <li>You can control cookies through your browser settings.</li>
    </ul>
    <h2>4. Sharing Your Information</h2>
    <ul>
      <li>We do not sell or rent your personal information to third parties.</li>
      <li>We may share information with service providers who help us operate our site and process orders.</li>
      <li>We may disclose information if required by law or to protect our rights.</li>
    </ul>
    <h2>5. Data Security</h2>
    <ul>
      <li>We implement reasonable security measures to protect your information.</li>
      <li>No method of transmission over the Internet is 100% secure; we cannot guarantee absolute security.</li>
    </ul>
    <h2>6. Your Rights</h2>
    <ul>
      <li>You may access, update, or delete your personal information by contacting us.</li>
      <li>You may opt out of marketing communications at any time.</li>
    </ul>
    <h2>7. Changes to This Policy</h2>
    <p>We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new policy on this page.</p>
    <h2>8. Contact</h2>
    <p>If you have any questions about this Privacy Policy, please contact us at <a href="mailto:support@iwalewagallery.com">support@iwalewagallery.com</a>.</p>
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
