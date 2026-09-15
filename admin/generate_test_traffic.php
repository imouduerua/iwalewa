<?php
require_once __DIR__ . '/../db/connection.php';

// Insert test data with recent timestamps
$testData = [
    ['United States', 'California', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)', -23],
    ['United States', 'New York', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)', -22],
    ['Nigeria', 'Lagos', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3)', -21],
    ['United Kingdom', 'England', 'Mozilla/5.0 (Windows NT 10.0)', -20],
    ['Canada', 'Ontario', 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_0)', -19],
    ['Nigeria', 'Lagos', 'Mozilla/5.0 (Windows NT 10.0)', -18],
    ['United States', 'Texas', 'Mozilla/5.0 (Linux; Android 10)', -17],
    ['India', 'Maharashtra', 'Mozilla/5.0 (Windows NT 10.0)', -16],
    ['South Africa', 'Gauteng', 'Mozilla/5.0 (iPhone; CPU iPhone OS 15_0)', -15],
    ['Germany', 'Berlin', 'Mozilla/5.0 (Windows NT 10.0)', -14],
    ['France', 'Ile-de-France', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)', -13],
    ['United States', 'California', 'Mozilla/5.0 (Windows NT 10.0)', -12],
    ['Nigeria', 'Lagos', 'Mozilla/5.0 (Linux; Android 11)', -11],
    ['United Kingdom', 'Scotland', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0)', -10],
    ['Canada', 'British Columbia', 'Mozilla/5.0 (Windows NT 10.0)', -9],
    ['Australia', 'New South Wales', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 11_6_1)', -8],
    ['United States', 'Florida', 'Mozilla/5.0 (Windows NT 10.0)', -7],
    ['Nigeria', 'Abuja', 'Mozilla/5.0 (Linux; Android 12)', -6],
    ['India', 'Karnataka', 'Mozilla/5.0 (Windows NT 10.0)', -5],
    ['United States', 'New York', 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_5)', -4],
    ['Germany', 'Bavaria', 'Mozilla/5.0 (Windows NT 10.0)', -3],
    ['United States', 'Texas', 'Mozilla/5.0 (Linux; Android 10)', -2],
    ['Nigeria', 'Lagos', 'Mozilla/5.0 (Windows NT 10.0)', -1],
];

foreach ($testData as $data) {
    $country = $data[0];
    $state = $data[1];
    $userAgent = $data[2];
    $hoursAgo = $data[3];
    
    $visitTime = date('Y-m-d H:i:s', strtotime("$hoursAgo hours"));
    $ipAddress = '192.168.' . rand(0, 255) . '.' . rand(1, 255);
    
    $stmt = $connect->prepare("INSERT INTO visits (user_id, email, ip_address, country, state, user_agent, visit_time) VALUES (NULL, NULL, ?, ?, ?, ?, ?)");
    $stmt->bind_param('sssss', $ipAddress, $country, $state, $userAgent, $visitTime);
    $stmt->execute();
    $stmt->close();
    echo "Inserted visit: $country, $state at $visitTime<br>";
}

echo "Test data generation complete!";
$connect->close();
?>
