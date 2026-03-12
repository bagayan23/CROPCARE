<?php
header("Cache-Control: no-cache, must-revalidate");
header("Expires: 0");
header('Content-Type: application/json');
// Add this at the top of your PHP file

// In your readSensor function, add error handling
function readSensor($name, $conditionsCallback) {
    try {
        $valueFile = "$name.txt";
        $timeFile = "{$name}_time.txt";

        if (!file_exists($valueFile) || !file_exists($timeFile)) {
            throw new Exception("File not found");
        }

        $value = trim(file_get_contents($valueFile));
        $timestamp = intval(file_get_contents($timeFile));

        if ($value === '-' || time() - $timestamp > 5) {
            return [
                "value" => "-",
                "condition" => "OFF"
            ];
        }
        // Rest of your function...
    } catch (Exception $e) {
        return [
            "value" => "-",
            "condition" => "OFF"
        ];
    }
}

// Define condition logic for each sensor
$temperatureCond = function ($v) {
    $v = intval($v);
    return $v < 10 ? "Very Cold" : ($v < 20 ? "Cold" : ($v < 30 ? "Normal" : ($v < 35 ? "Warm" : ($v <= 40 ? "Hot" : "Very Hot"))));
};

$moistureCond = function ($v) {
    $v = intval($v);
    return $v < 30 ? "Dry" : ($v < 60 ? "Moist" : "Wet");
};

$phCond = function ($v) {
    $v = floatval($v);
    return $v < 6.5 ? "Acidic" : ($v <= 7.5 ? "Neutral" : "Alkaline");
};

$humidityCond = function ($v) {
    $v = intval($v);
    return $v < 30 ? "Low" : ($v <= 60 ? "Normal" : "High");
};

echo json_encode([
    "temperature" => readSensor("temperature", $temperatureCond),
    "moisture" => readSensor("moisture", $moistureCond),
    "ph" => readSensor("ph", $phCond),
    "humidity" => readSensor("humidity", $humidityCond)
]);