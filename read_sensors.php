<?php
header('Content-Type: application/json');
header('Cache-Control: no-cache');

$sensors = [
    'temperature' => 'temperature.txt',
    'moisture' => 'moisture.txt',
    'ph' => 'ph.txt',
    'humidity' => 'humidity.txt'
];

$data = [];
foreach ($sensors as $name => $file) {
    $value = @file_get_contents($file);
    $data[$name] = ($value === false) ? '-' : trim($value);
}

echo json_encode($data);
?>