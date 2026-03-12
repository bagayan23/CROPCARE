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
    <!-- Add Chart.js library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            padding-bottom: 30px;
        }

        .analytics {
            width: 100%;
            max-width: 1000px;
        }

        .charts-section {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .chart {
            width: 100%;
            max-width: 470px;
            padding: 15px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .chart canvas {
            width: 100% !important;
            height: auto !important;
            min-height: 200px;
        }

        /* Analytics section */
        .analytics {
            display: flex;
            flex-direction: column;
            padding: 15px;
        }

        .cards-section {
            display: flex;
            justify-content: space-between;
            gap: 5px;
            margin-bottom: 20px;
        }

        .card {
            padding: 15px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .filter-container {
            padding: 15px;
            border-radius: 8px;
            overflow: hidden;
            background: white;
            width: 100%;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .date-filter {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .input-row {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .date-time-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .input-pair {
            display: flex;
            gap: 5px;
            background: white;
        }

        .input-pair input {
            background: white;
        }

        .button-row {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 10px;
            width: 100%;
        }

        .date-input,
        .time-input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            flex: 1;
            min-width: 0;
        }

        .filter-btn {
            padding: 12px 16px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 15px;
            transition: background-color 0.3s;
            flex: 1;
            min-width: 120px;
            text-align: center;
        }

        .filter-btn.reset {
            background-color: #f44336;
        }

        .filter-btn:hover {
            background-color: #45a049;
        }

        .filter-btn.reset:hover {
            background-color: #d32f2f;
        }

        .informations {
            padding: 0 !important;
            margin-bottom: 20px !important;
        }

        /* Desktop view */
        @media (min-width: 768px) {
            .input-row {
                flex-direction: row;
                gap: 15px;
            }

            .date-time-group {
                flex-direction: row;
                align-items: center;
            }

            .button-row {
                justify-content: flex-end;
                margin-top: 0;
            }

            .date-input {
                width: 140px;
            }

            .time-input {
                width: 90px;
            }
        }
    </style>
</head>

<body>
    <!-- =============================HEADER================================= -->
    <?php include_once("partials/header.php") ?>
    <!-- =============================MAIN CONTENT================================= -->
    <section class="analytics">
        <div class="informations">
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
        </div>

        <div class="filter-container">
            <div class="date-filter">
                <div class="input-row">
                    <div class="date-time-group">
                        <label for="start-date">From:</label>
                        <div class="input-pair">
                            <input type="date" id="start-date" class="date-input">
                            <input type="time" id="start-time" class="time-input" value="00:00">
                        </div>
                    </div>

                    <div class="date-time-group">
                        <label for="end-date">To:</label>
                        <div class="input-pair">
                            <input type="date" id="end-date" class="date-input">
                            <input type="time" id="end-time" class="time-input" value="23:59">
                        </div>
                    </div>
                </div>

                <div class="button-row">
                    <button id="apply-filter" class="filter-btn">Sort</button>
                    <button id="reset-filter" class="filter-btn reset">Reset</button>
                </div>
            </div>
        </div>

        <div class="charts-section">
            <div class="chart">
                <canvas id="humidChart"></canvas>
            </div>
            <div class="chart">
                <canvas id="phChart"></canvas>
            </div>
            <div class="chart">
                <canvas id="moistChart"></canvas>
            </div>
            <div class="chart">
                <canvas id="tempChart"></canvas>
            </div>
        </div>
    </section>
    <!-- =============================NAVIGATION================================= -->
    <div class="navigation">

        <a href="home.php" class="nav-item">
            <span class="material-symbols-outlined">
                home
            </span>
            <div class="text">
                Home
            </div>
        </a>

        <a href="analytics.php" class="nav-item active">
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

    <style>

    </style>

    <!-- =============================SCRIPT================================= -->
    <script src="script.js"></script>
<script>
// Configuration for significant change thresholds
const UPDATE_THRESHOLDS = {
    ph: 0.2,        // Only update if pH changes by ±0.1
    temperature: 0.3, // Only update if temperature changes by ±0.5°C
    humidity: 2,     // Only update if humidity changes by ±2%
    moisture: 2      // Only update if moisture changes by ±2%
};

// Global variables
let lastSensorValues = {
    ph: null,
    humidity: null,
    temperature: null,
    moisture: null
};
let phChart, humidChart, tempChart, moistChart;
let eventSource;
let isFilterActive = false;
let currentFilterStart = null;
let currentFilterEnd = null;

// Main initialization
document.addEventListener('DOMContentLoaded', async function() {
    initializeCharts();
    setupEventListeners();
    await loadAllChartData();
    initializeRealTimeUpdates();
});

// Chart Management Functions
function initializeCharts() {
    phChart = initChart('phChart', 'pH Level', 'rgb(255, 165, 0)');
    humidChart = initChart('humidChart', 'Humidity (%)', 'rgb(98, 98, 255)');
    tempChart = initChart('tempChart', 'Temperature (°C)', 'rgb(255, 69, 69)');
    moistChart = initChart('moistChart', 'Moisture (%)', 'rgb(0, 197, 7)');
}

function initChart(canvasId, label, color) {
    const ctx = document.getElementById(canvasId).getContext('2d');
    return new Chart(ctx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: label,
                data: [],
                borderColor: color,
                borderWidth: 2,
                backgroundColor: `${color.replace(')', ', 0.2)')}`,
                pointBackgroundColor: color,
                pointBorderColor: '#fff',
                pointRadius: 4,
                pointHoverRadius: 6,
                tension: 0.3,
                fill: true
            }, {
                label: 'Ideal Range',
                data: [],
                borderColor: 'rgb(54, 162, 235)',
                borderWidth: 1,
                borderDash: [5, 5],
                backgroundColor: 'transparent',
                pointRadius: 0,
                tension: 0
            }]
        },
        options: getChartOptions(label)
    });
}

function setupEventListeners() {
    document.getElementById('apply-filter').addEventListener('click', applyDateFilter);
    document.getElementById('reset-filter').addEventListener('click', resetDateFilter);
    
    window.addEventListener('resize', debounce(function() {
        [phChart, humidChart, tempChart, moistChart].forEach(chart => chart.resize());
    }, 250));
    
    window.addEventListener('beforeunload', function() {
        if (eventSource) eventSource.close();
    });
}

function getChartOptions(title) {
    const ranges = {
        'pH Level': { min: 0, max: 14, step: 2 },
        'Humidity (%)': { min: 0, max: 100, step: 10 },
        'Temperature (°C)': { min: 0, max: 50, step: 5 },
        'Moisture (%)': { min: 0, max: 100, step: 10 }
    };
    
    const currentRange = ranges[title] || { min: 0, max: 100, step: 10 };
    
    return {
        responsive: true,
        maintainAspectRatio: false,
        animation: {
            duration: 800,
            easing: 'easeOutQuad',
            animateScale: false,
            animateRotate: false
        },
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: {
                    usePointStyle: true,
                    padding: 20
                }
            },
            title: {
                display: true,
                text: title,
                font: { 
                    size: 18, 
                    weight: 'bold'
                }
            },
            tooltip: {
                mode: 'index',
                intersect: false,
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) label += ': ';
                        label += context.parsed.y.toFixed(2);
                        if (title.includes('Temperature')) label += '°C';
                        else if (title.includes('Humidity') || title.includes('Moisture')) label += '%';
                        return label;
                    }
                }
            }
        },
        scales: {
            y: {
                min: currentRange.min,
                max: currentRange.max,
                ticks: { 
                    stepSize: currentRange.step
                }
            },
            x: { 
                ticks: { 
                    maxRotation: 45, 
                    minRotation: 45
                }
            }
        }
    };
}

// Data Loading Functions
async function loadAllChartData() {
    showLoadingState();
    await Promise.all([
        loadChartData(phChart, 'ph'),
        loadChartData(humidChart, 'humidity'),
        loadChartData(tempChart, 'temperature'),
        loadChartData(moistChart, 'moisture')
    ]);
}

async function loadChartData(chart, sensorType) {
    try {
        const endpoint = isFilterActive 
            ? `get_filtered_data.php?sensor=${sensorType}&start=${currentFilterStart}&end=${currentFilterEnd}`
            : `get_initial_data.php?sensor=${sensorType}`;
            
        const response = await fetch(endpoint);
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        
        const data = await response.json();
        updateChartWithData(chart, sensorType, data);
    } catch (error) {
        console.error(`Error loading ${sensorType} data:`, error);
        showError(`Failed to load ${sensorType} data`);
    }
}

function updateChartWithData(chart, sensorType, data) {
    const readings = isFilterActive ? data.readings : [...data.readings].reverse();
    
    chart.data.labels = readings.map(item => 
        formatTimeLabel(new Date(item.reading_time))
    );
    
    chart.data.datasets[0].data = readings.map(item => parseFloat(item.value));
    
    const idealValues = {
        'ph': 7.0, 'temperature': 25.0, 'humidity': 50.0, 'moisture': 40.0
    };
    
    chart.data.datasets[1].data = Array(readings.length).fill(idealValues[sensorType]);
    
    chart.update();
}

// Filter Functions
async function applyDateFilter() {
    const startDate = document.getElementById('start-date').value;
    const startTime = document.getElementById('start-time').value;
    const endDate = document.getElementById('end-date').value;
    const endTime = document.getElementById('end-time').value;
    
    if (!startDate || !endDate) {
        showError('Please select both start and end dates');
        return;
    }
    
    if (new Date(startDate + ' ' + startTime) > new Date(endDate + ' ' + endTime)) {
        showError('End datetime must be after start datetime');
        return;
    }
    
    if (eventSource) eventSource.close();
    
    isFilterActive = true;
    currentFilterStart = `${startDate} ${startTime}`;
    currentFilterEnd = `${endDate} ${endTime}`;
    
    showLoadingState();
    await loadAllChartData();
}

function resetDateFilter() {
    isFilterActive = false;
    currentFilterStart = null;
    currentFilterEnd = null;
    
    document.getElementById('start-date').value = '';
    document.getElementById('start-time').value = '00:00';
    document.getElementById('end-date').value = '';
    document.getElementById('end-time').value = '23:59';
    
    showLoadingState();
    loadAllChartData().then(() => {
        if (typeof EventSource !== 'undefined') {
            initializeRealTimeUpdates();
        }
    });
}

// Real-time Functions
function initializeRealTimeUpdates() {
    if (isFilterActive || typeof EventSource === 'undefined') {
        if (typeof EventSource === 'undefined') {
            console.log('SSE not supported - falling back to polling');
            setInterval(fetchLatestData, 3000);
        }
        return;
    }
    
    eventSource = new EventSource('sse_updates.php');
    
    eventSource.onmessage = function(event) {
        try {
            updateChartsWithNewData(JSON.parse(event.data));
        } catch (error) {
            console.error('Error processing SSE data:', error);
        }
    };
    
    eventSource.onerror = function() {
        console.log('SSE connection error - attempting to reconnect...');
        setTimeout(initializeRealTimeUpdates, 5000);
    };
}

function updateChartsWithNewData(data) {
    if (isFilterActive) return;
    
    const timeLabel = formatTimeLabel(new Date(data.timestamp * 1000));
    let hasUpdates = false;
    
    ['ph', 'humidity', 'temperature', 'moisture'].forEach(sensor => {
        if (data[sensor] && data[sensor] !== '-' && data[sensor] !== null) {
            const currentValue = parseFloat(data[sensor]);
            
            if (lastSensorValues[sensor] === null || 
                Math.abs(lastSensorValues[sensor] - currentValue) >= UPDATE_THRESHOLDS[sensor]) {
                
                const chart = getChartForSensor(sensor);
                if (chart) {
                    addDataPoint(chart, sensor, timeLabel, currentValue);
                    lastSensorValues[sensor] = currentValue;
                    hasUpdates = true;
                    
                    // Record significant change in database
                    recordSignificantChange(sensor, currentValue);
                }
            }
        }
    });
    
    if (!hasUpdates) {
        updateTimeLabels(timeLabel);
    }
}

function recordSignificantChange(sensorType, value) {
    // Send to your backend to store in database
    fetch('read_sensors.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            sensor: sensorType,
            value: value,
            timestamp: Math.floor(Date.now() / 1000)
        })
    }).catch(error => console.error('Error recording data:', error));
}

function updateTimeLabels(timeLabel) {
    [phChart, humidChart, tempChart, moistChart].forEach(chart => {
        if (chart.data.labels.length > 0) {
            chart.data.labels[chart.data.labels.length - 1] = timeLabel;
            chart.update('quiet');
        }
    });
}

function getChartForSensor(sensor) {
    const charts = {
        'ph': phChart, 'humidity': humidChart,
        'temperature': tempChart, 'moisture': moistChart
    };
    return charts[sensor];
}

function addDataPoint(chart, sensorType, label, value) {
    // Add new data point
    chart.data.labels.push(label);
    chart.data.datasets[0].data.push(value);
    
    // Update ideal range
    const idealValues = {
        'ph': 7.0, 'temperature': 25.0,
        'humidity': 50.0, 'moisture': 40.0
    };
    chart.data.datasets[1].data.push(idealValues[sensorType]);
    
    // Remove oldest point if needed
    if (chart.data.labels.length > 8) {
        chart.data.labels.shift();
        chart.data.datasets[0].data.shift();
        chart.data.datasets[1].data.shift();
    }
    
    // Smooth update
    chart.update({
        duration: 600,
        easing: 'easeOutQuad',
        lazy: true
    });
}

// Utility Functions
function showLoadingState() {
    [phChart, humidChart, tempChart, moistChart].forEach(chart => {
        chart.data.labels = ['Loading...'];
        chart.data.datasets[0].data = [0];
        chart.data.datasets[1].data = [0];
        chart.update();
    });
}

// Updated formatTimeLabel function to handle filtered dates differently
function formatTimeLabel(date) {
    if (isFilterActive) {
        // For filtered data, show both date and time
        return date.toLocaleDateString('en-US', { 
            month: 'short', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    } else {
        // For real-time data, show time and weekday
        return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) + 
               '\n' + date.toLocaleDateString('en-US', { weekday: 'short' });
    }
}
async function fetchLatestData() {
    try {
        const response = await fetch('get_initial_data.php');
        updateChartsWithNewData(await response.json());
    } catch (error) {
        console.error('Polling error:', error);
    }
}

function debounce(func, wait) {
    let timeout;
    return function() {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, arguments), wait);
    };
}

function showError(message) {   
    alert(message);
}
</script>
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