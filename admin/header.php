<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'Newsletter') {
    $allowedPages = ['newsletter', 'camera_2fa', 'logouta', 'logina', 'newsletter.php', 'camera_2fa.php', 'logouta.php', 'logina.php'];
    $currentPage = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    if (!in_array($currentPage, $allowedPages)) {
        header('Location: newsletter');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Offcanvas Navbar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <!-- Boostrap icon-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Google fonts -->
 <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Theme System -->
<link rel="stylesheet" href="../admin/theme.css">
<script src="../admin/theme.js"></script>

<!-- Your custom JS -->
<script src="../admin/charts.js"></script>
<script src="../admin/script.js"></script>
</head>

<header>


<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container-fluid">
    <!-- Sidebar Toggle (Mobile) -->
    <!-- This button will always show and trigger the offcanvas -->
<button class="btn btn-link text-white" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar">
  <i class="fas fa-bars fa-lg"></i>
</button>

    <!-- Brand Logo -->
    <a class="navbar-brand fw-bold" href="#">Iwalewa's Admin</a>

    <!-- Top Navbar -->
    <div class="d-flex align-items-center">
      <!-- Dark Mode Toggle -->

      <!-- Notifications Dropdown -->
      <div class="dropdown me-3">
        <button class="btn btn-link text-white position-relative" data-bs-toggle="dropdown" aria-expanded="false" id="notifDropdownBtn">
          <i class="fas fa-bell"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="notifCount">0</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end p-0" id="notifDropdown">
          <!-- All notification content will be rendered by JS -->
        </ul>
      </div>

      <!-- User Dropdown -->
      <div class="dropdown">
        <button class="btn btn-link text-white dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
          <img src="https://ui-avatars.com/api/?name=Admin&background=fff&color=6366f1" class="rounded-circle me-2" width="32">
          Admin
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profile</a></li>
          <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="https://iwalewagallery.com" target="blank"><i class="fas fa-globe me-2"></i> iwalewagallery</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="logouta"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
        </ul>
      </div>
    </div>
  </div>
</nav>
</header>
<body class="bg-light">



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Ensure dropdowns work
if (window.bootstrap) {
  document.querySelectorAll('[data-bs-toggle="dropdown"]').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.stopPropagation();
      var dropdown = bootstrap.Dropdown.getOrCreateInstance(btn);
      dropdown.toggle();
    });
  });
}

// Fetch notifications from server (AJAX)
function fetchNotifications() {
  fetch('../admin/get_alerts.php')
    .then(res => res.ok ? res.json() : [])
    .then(data => {
      let notifDropdown = document.getElementById('notifDropdown');
      let notifCount = document.getElementById('notifCount');
      notifDropdown.innerHTML = '';
      let unreadCount = data.filter(alert => !alert.read).length;
      notifDropdown.innerHTML += `<li><h6 class='dropdown-header' id='notifHeader'>Notifications (${unreadCount})</h6></li>`;
      if (data.length === 0) {
        notifDropdown.innerHTML += `<li><span class='dropdown-item text-muted'>No new notifications</span></li>`;
      } else {
        data.slice(0, 5).forEach((alert, idx) => {
          let link = '#';
          let icon = '<i class="fas fa-info-circle text-primary me-2"></i>';
          let bg = '';
          let unreadClass = alert.read ? '' : 'fw-bold';
          if(alert.type === 'user') { link = 'users.php'; icon = '<i class="fas fa-user-plus text-success me-2"></i>'; bg = 'notif-user'; }
          if(alert.type === 'artist') { link = 'artistsa.php'; icon = '<i class="fas fa-paint-brush text-warning me-2"></i>'; bg = 'notif-artist'; }
          if(alert.type === 'product') { link = 'producta.php'; icon = '<i class="fas fa-box text-info me-2"></i>'; bg = 'notif-product'; }
          if(alert.type === 'chat') { link = 'livechats.php'; icon = '<i class="fas fa-comments text-secondary me-2"></i>'; bg = 'notif-chat'; }
          if(alert.type === 'order') { link = 'alerts.php'; icon = '<i class="fas fa-shopping-cart text-danger me-2"></i>'; bg = alert.message.includes('Failed') ? 'notif-failed' : 'notif-order'; }
          notifDropdown.innerHTML += `<li><a class='dropdown-item d-flex align-items-center ${bg} ${unreadClass}' href='${link}' data-id='${alert.id}'>${icon}<span>${alert.message}</span></a></li>`;
        });
      }
      notifDropdown.innerHTML += `<li><a class='dropdown-item text-center text-primary' href='#' id='markAllRead'>Mark all as read</a></li>`;
      notifDropdown.innerHTML += `<li><hr class='dropdown-divider'></li>`;
      notifDropdown.innerHTML += `<li><a class='dropdown-item text-center' href='#' id='viewAllAlerts'>View all</a></li>`;
      notifCount.textContent = unreadCount;
      document.getElementById('markAllRead').onclick = function(e) {
        e.preventDefault();
        fetch('../admin/get_alerts.php?action=markAllRead', { method: 'POST' })
          .then(() => fetchNotifications());
      };
      notifDropdown.querySelectorAll('a[data-id]').forEach(a => {
        a.addEventListener('click', function(e) {
          fetch('../admin/get_alerts.php?action=markRead&id=' + a.getAttribute('data-id'), { method: 'POST' })
            .then(() => fetchNotifications());
        });
      });
      document.getElementById('viewAllAlerts').onclick = function(e) {
        e.preventDefault();
        window.location.href = 'notifications.php';
      };
    })
    .catch(() => {
      let notifDropdown = document.getElementById('notifDropdown');
      let notifCount = document.getElementById('notifCount');
      if (notifDropdown) {
        notifDropdown.innerHTML = `<li><span class='dropdown-item text-muted'>Notifications unavailable</span></li>`;
      }
      if (notifCount) {
        notifCount.textContent = '0';
      }
    });
}
fetchNotifications();
setInterval(fetchNotifications, 10000); // Refresh every 10s
</script>

<style>
#notifDropdown {
  max-height: 340px;
  min-width: 340px;
  width: 340px;
  overflow-y: auto;
}
#notifDropdown .dropdown-item.notif-user { background: #e9fbe9; }
#notifDropdown .dropdown-item.notif-artist { background: #fffbe9; }
#notifDropdown .dropdown-item.notif-product { background: #e9f4fb; }
#notifDropdown .dropdown-item.notif-chat { background: #f3f3f3; }
#notifDropdown .dropdown-item.notif-order { background: #fbe9f0; }
#notifDropdown .dropdown-item.notif-failed { background: #fdeaea; color: #b02a37; font-weight: 500; }
#notifDropdown .dropdown-item span { white-space: normal; }
#notifDropdown .dropdown-item:hover { background: #d1e7fd !important; }
</style>
</body>
</html>