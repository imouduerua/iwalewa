      
<!-- Always offcanvas on all screen sizes -->
<div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="sidebar" data-bs-scroll="true" data-bs-backdrop="true">
  <div class="offcanvas-header border-bottom border-secondary">
    <div class="d-flex align-items-center">
      <!-- <img src="../pics/iwalewa-header.png" alt="Logo" width="30" class="me-2"> -->
      <h5 class="offcanvas-title mb-0">Iwalewa's Admin Panel</h5>
    </div>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  
  <div class="offcanvas-body p-0">
    <?php $isNewsletter = isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'Newsletter'; ?>
<nav class="nav flex-column">
      <!-- Dashboard -->
      <?php if (!$isNewsletter): ?>
      <div class="nav-item">
        <a class="nav-link text-white py-3 border-bottom border-secondary d-flex align-items-center" href="dashboarda">
          <i class="fas fa-tachometer-alt me-3 fs-5"></i>
          <span class="fs-6">Dashboard</span>
        </a>
      </div>
      <?php endif; ?>
      
      <!-- Users -->
      <?php if (!$isNewsletter): ?>
      <div class="nav-item">
        <a class="nav-link text-white py-3 border-bottom border-secondary d-flex align-items-center" href="users">
          <i class="fas fa-users me-3 fs-5"></i>
          <span class="fs-6">User Management</span>
          <span class="badge bg-primary ms-auto">New</span>
        </a>
      </div>
      <?php endif; ?>

      <!-- Admins (visible only to super admin) -->
      <?php if (!$isNewsletter && isset($_SESSION['admin_email']) && $_SESSION['admin_email'] === 'imouduerua@iwalewagallery.com'): ?>
      <div class="nav-item">
        <a class="nav-link text-white py-3 border-bottom border-secondary d-flex align-items-center" href="admins">
          <i class="fas fa-users me-3 fs-5"></i>
          <span class="fs-6">Admin Management</span>
          <span class="badge bg-primary ms-auto">New</span>
        </a>
      </div>
      <?php endif; ?>

      <!-- Products -->
      <?php if (!$isNewsletter): ?>
      <div class="nav-item">
        <a class="nav-link text-white py-3 border-bottom border-secondary d-flex align-items-center" href="producta">
          <i class="fas fa-bars me-3 fs-5"></i>
          <span class="fs-6">Products</span>
        </a>
      </div>
      <?php endif; ?>

      <!-- Artists -->
      <?php if (!$isNewsletter): ?>
      <div class="nav-item">
        <a class="nav-link text-white py-3 border-bottom border-secondary d-flex align-items-center" href="artistsa">
          <i class="fas fa-paint-brush me-3 fs-5"></i>
          <span class="fs-6">Artists</span>
        </a>
      </div>
      <?php endif; ?>

      <!-- Newsletter -->
      <div class="nav-item">
        <a class="nav-link text-white py-3 border-bottom border-secondary d-flex align-items-center" href="newsletter">
          <i class="fas fa-envelope me-3 fs-5"></i>
          <span class="fs-6">Newsletter / Broadcast</span>
        </a>
      </div>
        <!-- Blog Submissions Review -->
        <div class="nav-item">
          <a class="nav-link text-white py-3 border-bottom border-secondary d-flex align-items-center" href="blog_submissions_review">
            <i class="fas fa-file-alt me-3 fs-5"></i>
            <span class="fs-6">Blog Submissions</span>
            <span class="badge bg-warning ms-auto">Review</span>
          </a>
        </div>

      <!-- Fairs & Events (visible only to super admin) -->
      <?php if (!$isNewsletter && isset($_SESSION['admin_email']) && $_SESSION['admin_email'] === 'imouduerua@iwalewagallery.com'): ?>
        <div class="nav-item">
          <a class="nav-link text-white py-3 border-bottom border-secondary d-flex align-items-center" href="instagram_carousel_admin">
            <i class="fas fa-envelope me-3 fs-5"></i>
            <span class="fs-6">Instagram carousel</span>
          </a>
        </div>
        <div class="nav-item">
          <a class="nav-link text-white py-3 border-bottom border-secondary d-flex align-items-center" href="events">
            <i class="fas fa-calendar-alt me-3 fs-5"></i>
            <span class="fs-6">Fairs & Events</span>
          </a>
        </div>
      <?php endif; ?>
      
      <!-- Affiliate Programme -->
      <?php if (!$isNewsletter): ?>
      <div class="nav-item">
        <a class="nav-link text-white py-3 border-bottom border-secondary d-flex align-items-center" 
           data-bs-toggle="collapse" href="#affiliateCollapse">
          <i class="fas fa-link me-3 fs-5"></i>
          <span class="fs-6">Affiliate Programme</span>
          <i class="fas fa-chevron-down ms-auto fs-6"></i>
        </a>
        <div class="collapse bg-dark-darken" id="affiliateCollapse">
          <div class="nav flex-column py-2">
            <a href="affiliates" class="nav-link text-white ps-5 py-2"><i class="fas fa-list me-2"></i>Manage Affiliates</a>
            <a href="affiliate_payouts" class="nav-link text-white ps-5 py-2"><i class="fas fa-money-bill me-2"></i>Payouts</a>
          </div>
        </div>
      </div>
      <?php endif; ?>
      
      <!-- Nested Dropdown Example -->
      <?php if (!$isNewsletter): ?>
      <div class="nav-item">
        <a class="nav-link text-white py-3 border-bottom border-secondary d-flex align-items-center" 
           data-bs-toggle="collapse" href="#settingsCollapse">
          <i class="fas fa-cog me-3 fs-5"></i>
          <span class="fs-6">Settings</span>
          <i class="fas fa-chevron-down ms-auto fs-6"></i>
        </a>
        <div class="collapse bg-dark-darken" id="settingsCollapse">
          <div class="nav flex-column py-2">
            <a href="settings-general.php" class="nav-link text-white ps-5 py-2">General</a>
            <a href="settings-security.php" class="nav-link text-white ps-5 py-2">Security</a>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </nav>
    
    <!-- Bottom-aligned items -->
    <div class="position-absolute bottom-0 w-100 p-3 border-top border-secondary">
      <div class="d-flex align-items-center">
        <img src="https://ui-avatars.com/api/?name=Admin&background=6366f1&color=fff" 
             width="40" class="rounded-circle me-2">
        <div>
          <div class="fw-bold">Admin</div>
          <small class="text-muted"><?= htmlspecialchars($_SESSION['admin_role'] ?? 'Admin') ?></small>
        </div>
      </div>
    </div>
  </div>
</div>