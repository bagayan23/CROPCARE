<?php
require_once 'db/config.php';

// Set timezone to match your location
date_default_timezone_set('Asia/Manila');

$sensor = $_GET['sensor'] ?? 'ph';
$startDateTime = $_GET['start'] ?? '';
$endDateTime = $_GET['end'] ?? '';

// Validate datetime
if (empty($startDateTime) || empty($endDateTime)) {
    http_response_code(400);
    die(json_encode(['error' => 'Start and end datetimes are required']));
}

// Convert to MySQL datetime format
$startDateTime = date('Y-m-d H:i:s', strtotime($startDateTime));
$endDateTime = date('Y-m-d H:i:s', strtotime($endDateTime));

$table = $sensor . '_readings';

// Get filtered readings with formatted datetime
$stmt = $pdo->prepare("
    SELECT value, 
           DATE_FORMAT(reading_time, '%Y-%m-%d %H:%i:%s') as reading_time 
    FROM $table 
    WHERE reading_time BETWEEN :start_datetime AND :end_datetime
    ORDER BY reading_time ASC
    LIMIT 100
");
$stmt->execute([
    ':start_datetime' => $startDateTime,
    ':end_datetime' => $endDateTime
]);

// Get ideal range for this sensor
$ideal_ranges = [
    'ph' => [6.5, 7.0],
    'temperature' => [20, 25],
    'humidity' => [40, 60],
    'moisture' => [30, 50]
];

header('Content-Type: application/json');
echo json_encode([
    'readings' => $stmt->fetchAll(PDO::FETCH_ASSOC),
    'ideal_range' => $ideal_ranges[$sensor] ?? null,
    'filter_range' => [
        'start' => $startDateTime,
        'end' => $endDateTime
    ]
]);
?>