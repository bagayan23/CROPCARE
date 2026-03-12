<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Define the config file path
$configFile = 'wifi_config.txt';

try {
    // Check if file exists and is readable
    if (!file_exists($configFile) || !is_readable($configFile)) {
        throw new Exception('Config file missing or unreadable');
    }

    // Read and validate data
    $config = file($configFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    if (count($config) < 2) {
        throw new Exception('Invalid config format');
    }

    // Return response with success flag
    echo json_encode([
        'success' => true,
        'ssid' => trim($config[0]),
        'password' => trim($config[1])
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>