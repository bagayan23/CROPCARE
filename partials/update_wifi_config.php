<?php
header('Content-Type: application/json');

// 1. Authentication
if ($_SERVER['HTTP_API_KEY'] != '123456789') {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// 2. Validate input
$data = json_decode(file_get_contents('php://input'), true);
if (empty($data['ssid'])) {
    echo json_encode(['error' => 'SSID required']);
    exit;
}

// 3. Save to file in a format Arduino can read
$configContent = $data['ssid'] . "\n" . ($data['password'] ?? '');
file_put_contents('wifi_config.txt', $configContent);

echo json_encode(['success' => true]);
?>