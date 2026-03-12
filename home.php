<?php
session_name('cropcare_session');
session_start();
require 'db/config.php';

// // Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM plants");
$stmt->execute();
$plants = $stmt->fetchAll(PDO::FETCH_ASSOC);

$weatherApiKey = 'fee4072366634e9d86b220551250904';
$defaultLocation = 'San Bartolome, Novaliches, Philippines';
$weatherData = null;

function getWeatherData($apiKey, $location)
{
    $url = "http://api.weatherapi.com/v1/current.json?key=" . $apiKey . "&q=" . urlencode($location) . "&aqi=no";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}

$cacheFile = 'weather_cache.json';
$cacheTime = 30 * 60;

if (file_exists($cacheFile) && (time() - filemtime($cacheFile) < $cacheTime)) {
    $weatherData = json_decode(file_get_contents($cacheFile), true);
} else {
    try {
        $weatherData = getWeatherData($weatherApiKey, $defaultLocation);
        if ($weatherData && !isset($weatherData['error'])) {
            file_put_contents($cacheFile, json_encode($weatherData));
        }
    } catch (Exception $e) {
        error_log("Weather API error: " . $e->getMessage());
    }
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/svg+xml" href="resrources/logo.svg">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Rum+Raisin&display=swap" rel="stylesheet">
    <title>CropCare</title>

</head>

<body>
    <!-- ===================header=================== -->
    <?php include_once("partials/header.php") ?>
    <!-- ===================informations=================== -->
    <section class="informations">
        <!-- ===================weather=================== -->
        <div class="container-20 weather-info">
            <div class="info">
                <div class="location poppins-regular">
                    <?php
                    if ($weatherData && isset($weatherData['location']['name'])) {
                        echo htmlspecialchars($weatherData['location']['name']) . ', ' .
                            htmlspecialchars($weatherData['location']['country']);
                    } else {
                        echo htmlspecialchars($defaultLocation);
                    }
                    ?>
                </div>
                <div class="temperature poppins-medium">
                    <?php
                    if ($weatherData && isset($weatherData['current']['temp_c'])) {
                        echo round($weatherData['current']['temp_c']) . '°C';
                    } else {
                        echo '--°C';
                    }
                    ?>
                </div>
                <div class="weather-condition poppins-regular">
                    <?php
                    if ($weatherData && isset($weatherData['current']['condition']['text'])) {
                        echo htmlspecialchars($weatherData['current']['condition']['text']);
                    } else {
                        echo 'Weather data unavailable';
                    }
                    ?>
                </div>
                <div class="weather-details">
                    <?php if ($weatherData && isset($weatherData['current'])): ?>
                        <small>Wind: <?= $weatherData['current']['wind_kph'] ?? '--' ?> km/h</small>
                    <?php endif; ?>
                </div>
            </div>

            <div class="image-container">
                <?php if ($weatherData && isset($weatherData['current']['condition']['icon'])): ?>
                    <img src="<?= htmlspecialchars($weatherData['current']['condition']['icon']) ?>"
                        alt="<?= htmlspecialchars($weatherData['current']['condition']['text'] ?? 'Weather icon') ?>">
                <?php else: ?>
                    <img src="resrources/Weather.png" alt="Default weather icon">
                <?php endif; ?>
            </div>
        </div>
        <!-- ===================infos from esp=================== -->
        <div class="cards-container">
            <div class="container-20">
                <span class="material-symbols-outlined">
                    foggy
                </span>
                <div class="card-info">
                    <div class="title poppins-medium">
                        Humidity
                    </div>
                    <div class="number poppins-medium" id="humiditySensor">
                        Loading...
                    </div>
                </div>
            </div>

            <div class="container-20">
                <span class="ph material-symbols-outlined">
                    water_ph
                </span>
                <div class="card-info">
                    <div class="title poppins-medium">
                        pH Level
                    </div>
                    <div class="number poppins-medium" id="phSensor">
                        Loading...
                    </div>
                </div>
            </div>

            <div class="container-20">
                <span class=" moisture material-symbols-outlined">
                    psychiatry
                </span>
                <div class="card-info">
                    <div class="title poppins-medium">
                        Moisture
                    </div>
                    <div class="number poppins-medium" id="moistureSensor">
                        Loading...
                    </div>
                </div>
            </div>
            <div class="container-20">
                <span class="material-symbols-outlined temperature">
                    thermostat
                </span>
                <div class="card-info">
                    <div class="title poppins-medium">
                        Temp
                    </div>
                    <div class="number poppins-medium" id="tempSensor">
                        Loading...
                    </div>
                </div>
            </div>
        </div>

        <!-- ===================my plants=================== -->
        <?php if (!empty($plants)) : ?>
            <div class="cards-container-plants">
                <div class="cards-slider">
                    <?php foreach ($plants as $plant) : ?>
                        <a href="plant.php?id=<?= htmlspecialchars($plant['plant_id']) ?>" class="card">
                            <div class="filter"></div>
                            <div class="image-container">
                                <img src="resrources/<?= htmlspecialchars($plant['image']) ?>" alt="">
                            </div>
                            <div class="title">
                                <small class="poppins--medium-bold"><?= htmlspecialchars($plant['name']) ?></small>
                            </div>
                        </a>
                    <?php endforeach ?>

                </div>
                <div class="cards-slider">
                    <?php foreach ($plants as $plant) : ?>
                        <a href="plant.php?id=<?= htmlspecialchars($plant['plant_id']) ?>" class="card">
                            <div class="filter"></div>
                            <div class="image-container">
                                <img src="resrources/<?= htmlspecialchars($plant['image']) ?>" alt="">
                            </div>
                            <div class="title">
                                <small class="poppins--medium-bold"><?= htmlspecialchars($plant['name']) ?></small>
                            </div>
                        </a>
                    <?php endforeach ?>

                </div>


            </div>

        <?php endif ?>
        <!-- ===================inspect for diseases=================== -->
        <div class="inspect-diseases">

            <div class="container-20">
                <div class="headings">
                    <div class="texts">
                        <div class="heading1 poppins-bold">
                            Take a picture of your plant
                        </div>
                        <div class="heading poppins-regular">
                            Simply snap a photo of your plant to begin the diagnosis.
                        </div>
                    </div>
                    <div class="image-container">
                        <img src="resrources/recycling-icon-design.png" alt="">
                    </div>
                </div>
                <a href="disease.php" class="button-container">
                    <div class="button">
                        <div class="text">
                            Start capturing now
                        </div>
                        <span class="material-symbols-outlined">
                            arrow_forward_ios
                        </span>
                    </div>

                </a>
            </div>

        </div>
    </section>
    <!-- ===================navigation=================== -->
    <div class="navigation">

        <a href="home.php" class="nav-item active">
            <span class="material-symbols-outlined">
                home
            </span>
            <div class="text">
                Home
            </div>
        </a>

        <a href="analytics.php" class="nav-item">
            <span class="material-symbols-outlined">
                monitoring
            </span>
            <div class="text">
                Analytics
            </div>
        </a>

        <a href="history.php" class="nav-item">
            <span class="material-symbols-outlined">
                history
            </span>
            <div class="text">
                History
            </div>
        </a>

        <a href="profile.php" class="nav-item">
            <span class="material-symbols-outlined">
                settings
            </span>
            <div class="text">
                Settings
            </div>
        </a>

    </div>
    <!-- ===================script=================== -->
    <script src="script.js"></script>
    <script>
        let sensorUpdateInterval;
        const POLL_INTERVAL = 1000;
        // Add this at the top of your script
        const performance = window.performance || Date;
        const sensorCache = {};
        const globalConditions = {
            temperature: null,
            moisture: null,
            ph: null,
            humidity: null
        };
        const colorPriority = {
            '#8E1616': 4, // Dark Red (Highest)
            '#EA7300': 3, // Orange
            '#FFD63A': 2, // Yellow
            '#33b5e5': 1, // Blue (Green class)
            '#706D54': 0 // Grey
        };

        const colorToClass = {
            '#8E1616': 'status-red',
            '#EA7300': 'status-orange',
            '#FFD63A': 'status-yellow',
            '#33b5e5': 'status-green',
            '#706D54': 'status-grey'
        };
        // Add ranges to your sensorConfig (inside the const sensorConfig definition)
        const sensorConfig = {
            temperature: {
                valueElement: 'tempSensor',
                statusElement: 'temperatureStatus',
                unit: '°C',
                conditions: {
                    "Very Cold": "#8E1616",
                    "Cold": "#8E1616",
                    "Normal": "#33b5e5",
                    "Warm": "#FFD63A",
                    "Hot": "#EA7300",
                    "Very Hot": "#8E1616",
                    "OFF": "#ff4444"
                },
                ranges: [{
                        max: 10,
                        label: "Very Cold"
                    },
                    {
                        max: 20,
                        label: "Cold"
                    },
                    {
                        max: 30,
                        label: "Normal"
                    },
                    {
                        max: 35,
                        label: "Warm"
                    },
                    {
                        max: 40,
                        label: "Hot"
                    },
                    {
                        max: Infinity,
                        label: "Very Hot"
                    }
                ]
            },
            moisture: {
                valueElement: 'moistureSensor',
                statusElement: 'moistureStatus',
                unit: '%',
                conditions: {
                    "Very Dry": "#8E1616",
                    "Dry": "#8E1616",
                    "Submerged": "#8E1616",
                    "Moist": "#FFD63A",
                    "Wet": "#33b5e5",
                    "Idle": "#706D54",
                    "OFF": "#ff4444"
                },
                ranges: [{
                        max: 10,
                        label: "Very Dry"
                    },
                    {
                        max: 30,
                        label: "Dry"
                    },
                    {
                        max: 69,
                        label: "Moist"
                    },
                    {
                        max: 90,
                        label: "Wet"
                    },
                    {
                        max: Infinity,
                        label: "Submerged"
                    }
                ]
            },
            ph: {
                valueElement: 'phSensor',
                statusElement: 'phStatus',
                unit: '%',
                conditions: {
                    "Strongly Acidic": "#8E1616",
                    "Moderately Acidic": "#EA7300",
                    "Neutral": "#33b5e5",
                    "Moderately Alkaline": "#FFD63A",
                    "Strongly Alkaline": "#8E1616",
                    "Idle": "#706D54",
                    "OFF": "#ff4444"
                },
                ranges: [{
                        max: 5.5,
                        label: "Strongly Acidic"
                    },
                    {
                        max: 6.5,
                        label: "Moderately Acidic"
                    },
                    {
                        max: 7.3,
                        label: "Neutral"
                    },
                    {
                        max: 8.4,
                        label: "Moderately Alkaline"
                    },
                    {
                        max: Infinity,
                        label: "Strongly Alkaline"
                    }
                ]
            },
            humidity: {
                valueElement: 'humiditySensor',
                statusElement: 'humidityStatus',
                unit: '%',
                conditions: {
                    "Very Dry": "#8E1616",
                    "Dry": "#8E1616",
                    "Comfortable": "#33b5e5",
                    "Humid": "#FFD63A",
                    "Very Humid": "#EA7300",
                    "Idle": "#706D54",
                    "OFF": "#ff4444"
                },
                ranges: [{
                        max: 20,
                        label: "Very Dry"
                    },
                    {
                        max: 30,
                        label: "Dry"
                    },
                    {
                        max: 60,
                        label: "Comfortable"
                    },
                    {
                        max: 80,
                        label: "Humid"
                    },
                    {
                        max: Infinity,
                        label: "Very Humid"
                    }
                ]
            }

        };

        // Initial fetch function (optimized)
        function fetchAllSensors() {
            fetch('read_sensors.php')
                .then(response => {
                    if (!response.ok) throw new Error('Network error');
                    return response.json();
                })
                .then(data => {
                    Object.keys(sensorConfig).forEach(sensor => {
                        if (data[sensor] !== undefined) {
                            sensorCache[sensor] = data[sensor]; // Cache the value
                            const condition = getConditionForSensor(sensor, data[sensor]);
                            updateSensorDisplay(sensor, {
                                value: data[sensor],
                                condition: condition
                            });
                        }
                    });
                    updateNotificationDot();
                })
                .catch(error => {
                    console.error('Initial fetch error:', error);
                    Object.keys(sensorConfig).forEach(sensor => {
                        const config = sensorConfig[sensor];
                        document.getElementById(config.valueElement).innerText = "Loading...";
                        document.getElementById(config.statusElement).innerText = "Connecting...";
                    });
                });
        }

        // Polling fallback (if needed)
        function startPollingFallback() {
            console.log("Falling back to polling");
            fetchAllSensors();
            sensorUpdateInterval = setInterval(fetchAllSensors, POLL_INTERVAL);
        }

        // Unified display update
        function updateSensorDisplay(sensor, data) {
            const config = sensorConfig[sensor];
            const valueElement = document.getElementById(config.valueElement);
            const statusElement = document.getElementById(config.statusElement);

            if (data.value === "-") {
                valueElement.innerText = "OFF";
                valueElement.style.color = config.conditions["OFF"];
                valueElement.style.fontStyle = "italic";
                statusElement.innerText = "OFF";
                globalConditions[sensor] = null;
            } else {
                valueElement.innerText = data.value + config.unit;
                valueElement.style.color = "";
                valueElement.style.fontStyle = "";
                statusElement.innerText = data.condition;

                const color = config.conditions[data.condition] || "#000";
                statusElement.style.color = color;
                statusElement.style.fontStyle = "normal";
                globalConditions[sensor] = color;
            }
        }


        function updateNotificationDot() {
            const notificationDot = document.getElementById('notificationDot');
            let highestPriority = -1;
            let highestColor = null;

            Object.values(globalConditions).forEach(color => {
                if (color && colorPriority[color] !== undefined) {
                    const priority = colorPriority[color];
                    if (priority > highestPriority) {
                        highestPriority = priority;
                        highestColor = color;
                    }
                }
            });

            notificationDot.className = 'status-dot'; // Reset classes

            if (highestColor !== null) {
                notificationDot.classList.add(colorToClass[highestColor], 'show');
                notificationDot.style.display = 'block';
            } else {
                notificationDot.style.display = 'none';
            }
        }

        function initSensorUpdates() {
            // Initial fetch
            fetchAllSensors();

            // Performance tracking
            const perf = {
                updateCount: 0,
                totalLatency: 0,
                totalProcessing: 0,
                lastNavigationTime: performance.timing.navigationStart
            };

            // SSE connection with retry logic
            function connectSSE() {
                const eventSource = new EventSource('sse_updates.php');
                let reconnectAttempts = 0;
                const MAX_RECONNECT_ATTEMPTS = 5;
                const RECONNECT_DELAY = 2000; // 2 seconds

                eventSource.onopen = () => {
                    console.log('SSE connection established');
                    reconnectAttempts = 0;
                };

                eventSource.onmessage = (event) => {
                    const receiveTime = performance.now();

                    try {
                        const data = JSON.parse(event.data);
                        const processStart = performance.now();

                        // Calculate latency correctly
                        const serverTime = perf.lastNavigationTime + data.timestamp * 1000;
                        const latency = receiveTime - serverTime;

                        // Process updates
                        let needsUpdate = false;
                        Object.keys(sensorConfig).forEach(sensor => {
                            if (data.hasOwnProperty(sensor) && data[sensor] !== sensorCache[sensor]) {
                                sensorCache[sensor] = data[sensor];
                                const condition = getConditionForSensor(sensor, data[sensor]);
                                updateSensorDisplay(sensor, {
                                    value: data[sensor],
                                    condition: condition
                                });
                                needsUpdate = true;
                            }
                        });

                        if (needsUpdate) {
                            updateNotificationDot();
                        }

                        // Performance metrics
                        const processingTime = performance.now() - processStart;
                        perf.totalLatency += latency;
                        perf.totalProcessing += processingTime;
                        perf.updateCount++;

                        if (perf.updateCount % 10 === 0) {
                            console.log(`Avg Latency: ${(perf.totalLatency/perf.updateCount).toFixed(1)}ms`);
                            console.log(`Avg Processing: ${(perf.totalProcessing/perf.updateCount).toFixed(1)}ms`);
                        }
                    } catch (e) {
                        console.error('SSE parse error:', e);
                    }
                };

                eventSource.onerror = () => {
                    console.log('SSE error occurred');
                    eventSource.close();

                    if (reconnectAttempts < MAX_RECONNECT_ATTEMPTS) {
                        reconnectAttempts++;
                        console.log(`Attempting reconnect (${reconnectAttempts}/${MAX_RECONNECT_ATTEMPTS})...`);
                        setTimeout(connectSSE, RECONNECT_DELAY);
                    } else {
                        console.log('Max reconnect attempts reached, falling back to polling');
                        startPollingFallback();
                    }
                };
            }

            // Start the connection
            connectSSE();

            // Cleanup
            window.addEventListener('beforeunload', () => {
                if (sensorUpdateInterval) {
                    clearInterval(sensorUpdateInterval);
                }
            });
        }
        // Helper function to determine condition from value (similar to your PHP logic)
        function getConditionForSensor(sensor, value) {
            if (value === '-') return "OFF";

            const numericValue = parseFloat(value);
            const config = sensorConfig[sensor];

            for (const range of config.ranges) {
                if (numericValue <= range.max) {
                    return range.label;
                }
            }
            return "Unknown";
        }

        // Start when DOM is ready
        document.addEventListener('DOMContentLoaded', initSensorUpdates);
    </script>
</body>

</html>