<?php
error_reporting(0);
ini_set('display_errors', 0);

session_start();
require_once __DIR__ . '/../db/connection.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['admin_logged_in'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$response = [];

try {
    // Use CURRENT date for queries (not 1 year ago)
    $todayDate = date('Y-m-d');
    
    // ===== 1. HOURLY TRAFFIC (LAST 24 HOURS) =====
    $labels = [];
    $counts = [];
    
    for ($i = 23; $i >= 0; $i--) {
        $hour = date('Y-m-d H:00:00', strtotime("NOW -{$i} hours"));
        $labels[] = date('H:00', strtotime($hour));
        $counts[$hour] = 0;
    }
    
    $stmt = $connect->prepare("SELECT DATE_FORMAT(visit_time, '%Y-%m-%d %H:00:00') as hour, COUNT(*) as cnt FROM visits WHERE DATE(visit_time) = DATE(NOW()) GROUP BY hour");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            if (isset($counts[$row['hour']])) {
                $counts[$row['hour']] = (int)$row['cnt'];
            }
        }
        $stmt->close();
    }
    
    $response['hourly'] = [
        'labels' => $labels,
        'counts' => array_values($counts)
    ];
    
    // ===== 2. TOTAL VISITS =====
    $stmt = $connect->prepare("SELECT COUNT(*) as total FROM visits");
    $total = 0;
    if ($stmt) {
        $stmt->execute();
        $stmt->bind_result($total);
        $stmt->fetch();
        $stmt->close();
    }
    $response['total_visits'] = (int)$total;
    
    // ===== 3. UNIQUE VISITORS (LAST 24 HOURS) =====
    $unique = 0;
    
    $stmt = $connect->prepare("SELECT COUNT(DISTINCT ip_address) as unique_count FROM visits WHERE DATE(visit_time) = DATE(NOW())");
    if ($stmt) {
        $stmt->execute();
        $stmt->bind_result($unique);
        $stmt->fetch();
        $stmt->close();
    }
    $response['unique_visitors_24h'] = (int)$unique;
    
    // ===== 4. REGISTERED VS ANONYMOUS (LAST 24 HOURS) =====
    $registered = 0;
    $anonymous = 0;
    $stmt = $connect->prepare("SELECT COUNT(CASE WHEN user_id IS NOT NULL THEN 1 END) as registered, COUNT(CASE WHEN user_id IS NULL THEN 1 END) as anonymous FROM visits WHERE DATE(visit_time) = DATE(NOW())");
    if ($stmt) {
        $stmt->execute();
        $stmt->bind_result($registered, $anonymous);
        $stmt->fetch();
        $stmt->close();
    }
    $response['user_type_24h'] = [
        'registered' => (int)($registered ?? 0),
        'anonymous' => (int)($anonymous ?? 0)
    ];
    
    // ===== 5. TOP COUNTRIES (LAST 24 HOURS) =====
    $countries = [];
    $stmt = $connect->prepare("SELECT country, COUNT(*) as visits FROM visits WHERE DATE(visit_time) = DATE(NOW()) AND country IS NOT NULL AND country != '' GROUP BY country ORDER BY visits DESC LIMIT 10");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $countries[] = [
                'country' => $row['country'],
                'visits' => (int)$row['visits']
            ];
        }
        $stmt->close();
    }
    $response['top_countries_24h'] = $countries;
    
    // ===== 6. DEVICE BREAKDOWN (LAST 24 HOURS) =====
    $devices = ['mobile' => 0, 'tablet' => 0, 'desktop' => 0];
    
    $stmt = $connect->prepare("SELECT user_agent FROM visits WHERE DATE(visit_time) = DATE(NOW())");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $ua = $row['user_agent'];
            if (preg_match('/Mobile|Android|iPhone|iPad|iPod/', $ua)) {
                if (preg_match('/Tablet|iPad/', $ua)) {
                    $devices['tablet']++;
                } else {
                    $devices['mobile']++;
                }
            } else {
                $devices['desktop']++;
            }
        }
        $stmt->close();
    }
    $response['devices_24h'] = $devices;
    
    // ===== 7. DAILY TRAFFIC (LAST 7 DAYS) =====
    $dayLabels = [];
    $dayCounts = [];
    
    for ($i = 6; $i >= 0; $i--) {
        $day = date('Y-m-d', strtotime("NOW -{$i} days"));
        $dayLabels[] = date('M d', strtotime($day));
        $dayCounts[$day] = 0;
    }
    
    $startDate = date('Y-m-d', strtotime("NOW -6 days"));
    $endDate = date('Y-m-d', strtotime("NOW +1 day"));
    
    $stmt = $connect->prepare("SELECT DATE(visit_time) as day, COUNT(*) as cnt FROM visits WHERE DATE(visit_time) >= ? AND DATE(visit_time) <= ? GROUP BY day ORDER BY day ASC");
    if ($stmt) {
        $stmt->bind_param('ss', $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            if (isset($dayCounts[$row['day']])) {
                $dayCounts[$row['day']] = (int)$row['cnt'];
            }
        }
        $stmt->close();
    }
    
    $response['daily'] = [
        'labels' => $dayLabels,
        'counts' => array_values($dayCounts)
    ];
    
    // ===== 8. WEEKLY TRAFFIC (LAST 4 WEEKS) =====
    $weekLabels = [];
    $weekCounts = [];
    
    for ($i = 3; $i >= 0; $i--) {
        $weekStart = date('Y-m-d', strtotime("NOW -{$i} weeks Monday"));
        $weekLabels[] = "Week " . date('W', strtotime($weekStart));
        $weekCounts[$weekStart] = 0;
    }
    
    $startDate = date('Y-m-d', strtotime("NOW -3 weeks Monday"));
    $endDate = date('Y-m-d', strtotime("NOW +1 day"));
    
    $stmt = $connect->prepare("SELECT DATE_SUB(DATE(visit_time), INTERVAL DAYOFWEEK(visit_time)-2 DAY) as week_start, COUNT(*) as cnt FROM visits WHERE DATE(visit_time) >= ? AND DATE(visit_time) <= ? GROUP BY week_start ORDER BY week_start ASC");
    if ($stmt) {
        $stmt->bind_param('ss', $startDate, $endDate);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            if (isset($weekCounts[$row['week_start']])) {
                $weekCounts[$row['week_start']] = (int)$row['cnt'];
            }
        }
        $stmt->close();
    }
    
    $response['weekly'] = [
        'labels' => $weekLabels,
        'counts' => array_values($weekCounts)
    ];
    
} catch (Exception $e) {
    http_response_code(500);
    $response['error'] = $e->getMessage();
}

echo json_encode($response);
exit;
