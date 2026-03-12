<?php
require_once 'db/config.php';
date_default_timezone_set('Asia/Manila'); // Or your correct timezone

$sensor = $_GET['sensor'] ?? 'ph';
$table = $sensor . '_readings';

// Get last 7 readings (newest first)
$stmt = $pdo->prepare("
    SELECT value, reading_time 
    FROM $table 
    ORDER BY reading_time DESC 
    LIMIT 8
");
$stmt->execute();

// Ideal ranges
$ideal_ranges = [
    'ph' => [6.5, 7.0],
    'temperature' => [20, 25],
    'humidity' => [40, 60],
    'moisture' => [30, 50]
];

header('Content-Type: application/json');
echo json_encode([
    'readings' => $stmt->fetchAll(PDO::FETCH_ASSOC),
    'ideal_range' => $ideal_ranges[$sensor] ?? null
]);
?>