<?php 
session_start();
include '../db/connection.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: logina');
    exit;
}

// CSRF token generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

include '../admin/header.php'; 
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
  <link rel="stylesheet" href="theme.css">
</head>
<body class="container-fluid" style="font-family: 'Commissioner';">
  <div class="container-fluid">
    <div class="row">
      <?php include '../admin/sidebar.php'; ?>
      <main class="col-lg-12 col-md-9">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
          <h1 class="h2">Dashboard</h1>
        </div>
        <?php if (isset($_SESSION['admin_email'])): ?>
          <div class="alert alert-success mb-4">Welcome, <strong><?= htmlspecialchars($_SESSION['admin_email']) ?></strong>!</div>
        <?php endif; ?>

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
          <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <span class="badge bg-primary bg-opacity-10 text-primary mb-2">Total Customers</span>
                    <h2 class="mb-0">
                      <?php
                      $stmt = $connect->prepare("SELECT COUNT(*) FROM users");
                      $stmt->execute();
                      $stmt->bind_result($userCount);
                      $stmt->fetch();
                      echo number_format($userCount);
                      $stmt->close();
                      ?>
                    </h2>
                  </div>
                  <div class="bg-primary bg-opacity-10 p-3 rounded">
                    <i class="fas fa-users text-primary fs-4"></i>
                  </div>
                </div>
                <p class="text-muted mb-0 mt-2">
                  <small>Registered Users</small>
                </p>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-body">
                <div class="d-flex justify-content-between">
                  <div>
                    <span class="badge bg-success bg-opacity-10 text-success mb-2">Total Orders</span>
                    <h2 class="mb-0">
                      <?php
                      $stmt = $connect->prepare("SELECT COUNT(*) FROM orders");
                      $stmt->execute();
                      $stmt->bind_result($totalOrders);
                      $stmt->fetch();
                      echo number_format($totalOrders);
                      $stmt->close();
                      ?>
                    </h2>
                  </div>
                  <div class="bg-success bg-opacity-10 p-3 rounded">
                    <i class="fas fa-shopping-bag text-success fs-4"></i>
                  </div>
                </div>
                <p class="text-muted mb-0 mt-2">
                  <small>All Time</small>
                </p>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-body">
                <div class="d-flex justify-content-between">
                  <div>
                    <span class="badge bg-info bg-opacity-10 text-info mb-2">Active Artworks</span>
                    <h2 class="mb-0">
                      <?php
                      $stmt = $connect->prepare("SELECT COUNT(*) FROM artworks WHERE is_sold = 0");
                      $stmt->execute();
                      $stmt->bind_result($activeArtworks);
                      $stmt->fetch();
                      echo number_format($activeArtworks);
                      $stmt->close();
                      ?>
                    </h2>
                  </div>
                  <div class="bg-info bg-opacity-10 p-3 rounded">
                    <i class="fas fa-paint-brush text-info fs-4"></i>
                  </div>
                </div>
                <p class="text-muted mb-0 mt-2">
                  <small>Available for Sale</small>
                </p>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-body">
                <div class="d-flex justify-content-between">
                  <div>
                    <span class="badge bg-warning bg-opacity-10 text-warning mb-2">New This Week</span>
                    <h2 class="mb-0">
                      <?php
                      $stmt = $connect->prepare("SELECT COUNT(*) FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
                      $stmt->execute();
                      $stmt->bind_result($newUsers);
                      $stmt->fetch();
                      echo number_format($newUsers);
                      $stmt->close();
                      ?>
                    </h2>
                  </div>
                  <div class="bg-warning bg-opacity-10 p-3 rounded">
                    <i class="fas fa-user-plus text-warning fs-4"></i>
                  </div>
                </div>
                <p class="text-muted mb-0 mt-2">
                  <small>New Registrations</small>
                </p>
              </div>
            </div>
          </div>

          <?php if (isset($_SESSION['admin_email']) && $_SESSION['admin_email'] === 'imouduerua@iwalewagallery.com'): ?>
          <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-body">
                <div class="d-flex justify-content-between">
                  <div>
                    <span class="badge bg-danger bg-opacity-10 text-danger mb-2">Total Revenue</span>
                    <h2 class="mb-0">
                      <?php
                      $stmt = $connect->prepare("SELECT COALESCE(SUM(price), 0) FROM artworks WHERE is_sold = 1");
                      $stmt->execute();
                      $stmt->bind_result($totalRevenue);
                      $stmt->fetch();
                      echo '$' . number_format($totalRevenue, 2);
                      $stmt->close();
                      ?>
                    </h2>
                  </div>
                  <div class="bg-danger bg-opacity-10 p-3 rounded">
                    <i class="fas fa-dollar-sign text-danger fs-4"></i>
                  </div>
                </div>
                <p class="text-muted mb-0 mt-2">
                  <small>From Sold Artworks</small>
                </p>
              </div>
            </div>
          </div>
          <?php endif; ?>
        </div>


        <!-- Traffic Stats Cards -->
        <div class="row g-4 mb-4">
          <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <span class="badge bg-info bg-opacity-10 text-info mb-2">Today's Visits</span>
                    <h2 class="mb-0" id="todayVisits">-</h2>
                  </div>
                  <div class="bg-info bg-opacity-10 p-3 rounded">
                    <i class="fas fa-chart-line text-info fs-4"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <span class="badge bg-warning bg-opacity-10 text-warning mb-2">Last 7 Days</span>
                    <h2 class="mb-0" id="sevenDayVisits">-</h2>
                  </div>
                  <div class="bg-warning bg-opacity-10 p-3 rounded">
                    <i class="fas fa-chart-bar text-warning fs-4"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <span class="badge bg-success bg-opacity-10 text-success mb-2">Last 30 Days</span>
                    <h2 class="mb-0" id="thirtyDayVisits">-</h2>
                  </div>
                  <div class="bg-success bg-opacity-10 p-3 rounded">
                    <i class="fas fa-calendar text-success fs-4"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <span class="badge bg-secondary bg-opacity-10 text-secondary mb-2">Unique (24h)</span>
                    <h2 class="mb-0" id="uniqueVisitors">-</h2>
                  </div>
                  <div class="bg-secondary bg-opacity-10 p-3 rounded">
                    <i class="fas fa-user text-secondary fs-4"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Charts Section -->
        <div class="row g-4 mb-4">
          <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
              <div class="card-header">
                <h5 class="mb-0">Website Traffic (24h)</h5>
              </div>
              <div class="card-body" style="position: relative; height: 300px;">
                <canvas id="trafficChart"></canvas>
              </div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
              <div class="card-header">
                <h5 class="mb-0">Traffic Sources</h5>
              </div>
              <div class="card-body" style="position: relative; height: 300px;">
                <canvas id="trafficSourcesChart"></canvas>
              </div>
            </div>
          </div>
        </div>

        <!-- Daily & Weekly Traffic -->
        <div class="row g-4 mb-4">
          <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
              <div class="card-header">
                <h5 class="mb-0">Daily Traffic (7 Days)</h5>
              </div>
              <div class="card-body" style="position: relative; height: 250px;">
                <canvas id="dailyChart"></canvas>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
              <div class="card-header">
                <h5 class="mb-0">Weekly Traffic (4 Weeks)</h5>
              </div>
              <div class="card-body" style="position: relative; height: 250px;">
                <canvas id="weeklyChart"></canvas>
              </div>
            </div>
          </div>
        </div>

        <!-- Top Countries -->
        <div class="row g-4 mb-4">
          <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
              <div class="card-header">
                <h5 class="mb-0">Top Countries (24h)</h5>
              </div>
              <div class="card-body">
                <div id="topCountriesContainer"></div>
              </div>
            </div>
          </div>
        </div>

        <?php if (isset($_SESSION['admin_email']) && $_SESSION['admin_email'] === 'imouduerua@gmail.com'): ?>
        <!-- Recent Visits Notification -->
        <div class="row g-4 mb-4">
          <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Website Visits</h5>
                <a href="alerts.php" class="btn btn-sm btn-outline-primary">View All</a>
              </div>
              <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                <table class="table table-sm table-hover align-middle mb-0">
                  <thead>
                    <tr>
                      <th scope="col">Time</th>
                      <th scope="col">User</th>
                      <th scope="col">Email</th>
                      <th scope="col">IP</th>
                      <th scope="col">Device</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $stmt = $connect->prepare("SELECT visit_time, email, ip_address, country, state, user_agent FROM visits ORDER BY visit_time DESC LIMIT 10");
                    $stmt->execute();
                    $stmt->bind_result($visit_time, $visit_email, $visit_ip, $visit_country, $visit_state, $visit_agent);
                    while ($stmt->fetch()):
                    ?>
                    <tr>
                      <td><?= htmlspecialchars(date('M d, H:i', strtotime($visit_time))) ?></td>
                      <td><?= $visit_email ? '<span class="badge bg-success">Registered</span>' : '<span class="badge bg-secondary">Guest</span>' ?></td>
                      <td><?= htmlspecialchars($visit_email ?: '-') ?></td>
                      <td><?= htmlspecialchars($visit_ip) ?><br><span class="text-muted small"><?= htmlspecialchars($visit_country ?: '-') ?><?= $visit_state ? ', ' . htmlspecialchars($visit_state) : '' ?></span></td>
                      <td><span title="<?= htmlspecialchars($visit_agent) ?>"><?= htmlspecialchars(substr($visit_agent,0,30)) ?>...</span></td>
                    </tr>
                    <?php endwhile; $stmt->close(); ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <?php endif; ?>

        <!-- Live Chat Section -->
        <div class="row g-4 mb-4">
          <div class="col-12">
            <?php include '../livechat/admin_livechat.php'; ?>
          </div>
        </div>
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="theme.js"></script>
  
  <script>
    const charts = {
      traffic: null,
      sources: null,
      daily: null,
      weekly: null
    };
    
    // Create charts
    function createCharts() {
      console.log('Creating charts...');
      
      // Destroy existing charts first
      Object.values(charts).forEach(chart => {
        if (chart) chart.destroy();
      });
      
      try {
        // Traffic chart
        const trafficCtx = document.getElementById('trafficChart');
        if (trafficCtx && trafficCtx.parentElement) {
          charts.traffic = new Chart(trafficCtx.getContext('2d'), {
            type: 'line',
            data: { labels: [], datasets: [{ label: 'Hourly Visits', data: [], borderColor: '#0d6efd', backgroundColor: 'rgba(13, 110, 253, 0.1)', borderWidth: 2, fill: true, tension: 0.3 }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: true } }, scales: { y: { beginAtZero: true } } }
          });
        }
        
        // Sources chart
        const sourcesCtx = document.getElementById('trafficSourcesChart');
        if (sourcesCtx && sourcesCtx.parentElement) {
          charts.sources = new Chart(sourcesCtx.getContext('2d'), {
            type: 'doughnut',
            data: { labels: ['Mobile', 'Tablet', 'Desktop'], datasets: [{ data: [0, 0, 0], backgroundColor: ['#0d6efd', '#20c997', '#6c757d'], borderColor: ['#fff', '#fff', '#fff'], borderWidth: 2 }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
          });
        }
        
        // Daily chart
        const dailyCtx = document.getElementById('dailyChart');
        if (dailyCtx && dailyCtx.parentElement) {
          charts.daily = new Chart(dailyCtx.getContext('2d'), {
            type: 'bar',
            data: { labels: [], datasets: [{ label: 'Daily Visits', data: [], backgroundColor: '#20c997', borderColor: '#198754', borderWidth: 1 }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: true } }, scales: { y: { beginAtZero: true } } }
          });
        }
        
        // Weekly chart
        const weeklyCtx = document.getElementById('weeklyChart');
        if (weeklyCtx && weeklyCtx.parentElement) {
          charts.weekly = new Chart(weeklyCtx.getContext('2d'), {
            type: 'bar',
            data: { labels: [], datasets: [{ label: 'Weekly Visits', data: [], backgroundColor: '#0dcaf0', borderColor: '#0dcaf0', borderWidth: 1 }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: true } }, scales: { y: { beginAtZero: true } } }
          });
        }
        
        console.log('✅ All charts created successfully');
      } catch (error) {
        console.error('❌ Error creating charts:', error);
      }
    }
    
    // Update chart data
    async function updateDashboard() {
      try {
        console.log('📊 Fetching traffic data...');
        const response = await fetch('get_traffic.php');
        
        if (!response.ok) {
          console.error('❌ API error:', response.status);
          return;
        }
        
        const data = await response.json();
        console.log('✓ API response:', data);
        
        if (data.error) {
          console.error('❌ API returned error:', data.error);
          return;
        }
        
        // Update stat cards
        const todayVisits = data.daily?.counts?.[data.daily.counts.length - 1] || 0;
        document.getElementById('todayVisits').textContent = Number(todayVisits).toLocaleString();
        
        const sevenDay = data.daily?.counts ? data.daily.counts.reduce((a, b) => a + (parseInt(b) || 0), 0) : 0;
        document.getElementById('sevenDayVisits').textContent = Number(sevenDay).toLocaleString();
        
        const thirtyDay = data.weekly?.counts ? data.weekly.counts.reduce((a, b) => a + (parseInt(b) || 0), 0) : 0;
        document.getElementById('thirtyDayVisits').textContent = Number(thirtyDay).toLocaleString();
        
        document.getElementById('uniqueVisitors').textContent = Number(data.unique_visitors_24h || 0).toLocaleString();
        
        // Update charts
        if (charts.traffic && data.hourly) {
          charts.traffic.data.labels = data.hourly.labels;
          charts.traffic.data.datasets[0].data = data.hourly.counts;
          charts.traffic.update('none');
        }
        
        if (charts.sources && data.devices_24h) {
          charts.sources.data.datasets[0].data = [data.devices_24h.mobile || 0, data.devices_24h.tablet || 0, data.devices_24h.desktop || 0];
          charts.sources.update('none');
        }
        
        if (charts.daily && data.daily) {
          charts.daily.data.labels = data.daily.labels;
          charts.daily.data.datasets[0].data = data.daily.counts;
          charts.daily.update('none');
        }
        
        if (charts.weekly && data.weekly) {
          charts.weekly.data.labels = data.weekly.labels;
          charts.weekly.data.datasets[0].data = data.weekly.counts;
          charts.weekly.update('none');
        }
        
        // Update countries
        const container = document.getElementById('topCountriesContainer');
        if (data.top_countries_24h?.length > 0) {
          let html = '<div class="row">';
          data.top_countries_24h.forEach(item => {
            const pct = data.unique_visitors_24h > 0 ? ((item.visits / data.unique_visitors_24h) * 100).toFixed(1) : 0;
            html += `<div class="col-md-6 mb-3"><div class="d-flex justify-content-between mb-2"><strong>${item.country}</strong><span class="badge bg-primary">${item.visits}</span></div><div class="progress" style="height: 6px;"><div class="progress-bar" style="width: ${pct}%"></div></div><small class="text-muted">${pct}% of visitors</small></div>`;
          });
          html += '</div>';
          container.innerHTML = html;
        }
        
        console.log('✅ Dashboard updated');
      } catch (error) {
        console.error('❌ Error:', error);
      }
    }
    
    // Start on page load
    document.addEventListener('DOMContentLoaded', function() {
      console.log('🔄 Dashboard loading...');
      createCharts();
      updateDashboard();
      setInterval(updateDashboard, 10000);
    });
  </script>
</body>
</html>