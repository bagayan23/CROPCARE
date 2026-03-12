<?php
// Add these at the very top
require_once 'db/config.php'; // Add this line to include your database connection
ignore_user_abort(true);
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('Access-Control-Allow-Origin: *'); // For development only
date_default_timezone_set('Asia/Manila'); // Or your correct timezone

// Clear all output buffers without errors
while (ob_get_level() > 0) {
    ob_end_clean(); 
}
// Add these threshold values at the top of your file
$SENSOR_THRESHOLDS = [
    'ph' => 0.2,       // Record if pH changes by ±0.5
    'temperature' => .3, // Record if temperature changes by ±1°C
    'moisture' => 5,    // Record if moisture changes by ±3%
    'humidity' => 3     // Record if humidity changes by ±2%
];

// Sensor configuration
$SENSOR_TABLES = [
    'ph' => 'ph_readings',
    'temperature' => 'temperature_readings',
    'moisture' => 'moisture_readings',
    'humidity' => 'humidity_readings'
];

$SENSOR_FILES = [
    'temperature' => __DIR__.'/temperature.txt',
    'moisture' => __DIR__.'/moisture.txt',
    'ph' => __DIR__.'/ph.txt',
    'humidity' => __DIR__.'/humidity.txt',
    'powerState' => __DIR__.'/powerState.txt'
];

// Create default files if they don't exist
foreach ($SENSOR_FILES as $sensor => $file) {
    if (!file_exists($file)) {
        file_put_contents($file, $sensor === 'powerState' ? 'off' : '-');
    }
}
// Modified function to get the last recorded value for a sensor
function getLastSensorValue($sensor) {
    global $pdo, $SENSOR_TABLES;
    
    if (!array_key_exists($sensor, $SENSOR_TABLES)) {
        return null;
    }
    
    try {
        $table = $SENSOR_TABLES[$sensor];
        $stmt = $pdo->prepare("SELECT value FROM $table ORDER BY reading_time DESC LIMIT 1");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? (float)$result['value'] : null;
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        return null;
    }
}
// Modified function to record sensor data with threshold checking
function recordSensorData($sensor, $value) {
    global $pdo, $SENSOR_TABLES, $SENSOR_THRESHOLDS;
    
    if (!is_numeric($value) || !array_key_exists($sensor, $SENSOR_TABLES)) {
        return false;
    }
    
    // Get the last recorded value and threshold
    $lastValue = getLastSensorValue($sensor);
    $threshold = $SENSOR_THRESHOLDS[$sensor] ?? 0;
    
    // If no previous record exists or change exceeds threshold, record the new value
    if ($lastValue === null || abs($value - $lastValue) >= $threshold) {
        try {
            $table = $SENSOR_TABLES[$sensor];
            $stmt = $pdo->prepare("INSERT INTO $table (value) VALUES (?)");
            return $stmt->execute([$value]);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }
    
    return false; // No recording needed
}

// Handle POST requests (from Arduino)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postData = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    
    // Process power state
    $powerState = isset($postData['powerState']) ? 
                 (strtolower($postData['powerState']) === 'on' ? 'on' : 'off') : 'on';
    
    // Handle system off state
    if ($powerState === 'off') {
        foreach ($SENSOR_FILES as $sensor => $file) {
            if ($sensor !== 'powerState') {
                file_put_contents($file, '-');
            }
        }
        file_put_contents($SENSOR_FILES['powerState'], 'off');
        echo "SYSTEM_OFF";
        exit;
    }
    
    // Process sensor data
    $processedValues = ['powerState' => 'on'];
    foreach ($SENSOR_FILES as $sensor => $file) {
        if ($sensor === 'powerState') continue;
        
        if (isset($postData[$sensor])) {
            $value = $postData[$sensor];
            if (is_numeric($value)) {
                file_put_contents($file, $value);
                $processedValues[$sensor] = $value;
                // Record to database when receiving POST data  
                recordSensorData($sensor, $value);
            } else {
                file_put_contents($file, '-');
                $processedValues[$sensor] = '-';
            }
        }
    }
    
    file_put_contents($SENSOR_FILES['powerState'], 'on');
    echo "OK|" . json_encode($processedValues);
    exit;
}

// SSE Implementation
$lastSent = null;

// Initial state with powerState first
$initialData = ['powerState' => 'off', 'timestamp' => microtime(true)];
if (file_exists($SENSOR_FILES['powerState'])) {
    $initialData['powerState'] = trim(file_get_contents($SENSOR_FILES['powerState'])) === 'on' ? 'on' : 'off';
}
echo "data: ".json_encode($initialData)."\n\n";
flush();

// Main event loop
while (true) {
    $currentData = ['powerState' => 'off']; // Default to off
    $changed = false;
    
    // Get current power state
    if (file_exists($SENSOR_FILES['powerState'])) {
        $currentPowerState = trim(file_get_contents($SENSOR_FILES['powerState']));
        $currentData['powerState'] = ($currentPowerState === 'on') ? 'on' : 'off';
    }
    
    // Only get sensor values if system is on
    if ($currentData['powerState'] === 'on') {
        foreach ($SENSOR_FILES as $sensor => $file) {
            if ($sensor === 'powerState') continue;
            
            if (file_exists($file)) {
                $value = trim(file_get_contents($file));
                $currentData[$sensor] = is_numeric($value) ? $value : '-';
            } else {
                $currentData[$sensor] = '-';
            }
        }
    } else {
        // System is off - set all sensors to '-'
        foreach ($SENSOR_FILES as $sensor => $file) {
            if ($sensor !== 'powerState') {
                $currentData[$sensor] = '-';
            }
        }
    }
    
    // Check if anything changed
    if ($lastSent === null || json_encode($currentData) !== json_encode($lastSent)) {
        $currentData['timestamp'] = microtime(true);
        echo "data: ".json_encode($currentData)."\n\n";
        flush();
        $lastSent = $currentData;
    }
    
    usleep(500000); // 0.5 second delay
}
?>