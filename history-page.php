<?php
session_name('cropcare_session');
session_start();
require 'db/config.php';

// // Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$disease_info = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM disease_result WHERE disease_result_id = :disease_result_id");
$stmt->execute([':disease_result_id' => $disease_info]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
    <style>
        .disease-hitory {
            max-width: 800px;
        }
        
        /*.sample-information-container {*/
        /*    padding: 0 !important;*/
        /*}*/
    </style>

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
    <section class="disease-hitory">
        <!-- ===================header=================== -->
    <section class="header">
        <div class="logo poppins-regular">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#00c507">
                <path d="M342-80q-28 0-49-17t-28-44l-45-179h520l-45 179q-7 27-28 44t-49 17H342Zm138-560q0-90 61-156t152-80q5-1 9 1t8 5q4 3 5.5 7.5t.5 9.5q-11 79-64.5 137.5T520-644v84h280q17 0 28.5 11.5T840-520v80q0 33-23.5 56.5T760-360H200q-33 0-56.5-23.5T120-440v-80q0-17 11.5-28.5T160-560h280v-84q-78-13-131.5-71.5T244-853q-1-5 .5-9.5t5.5-7.5q4-3 8-5t9-1q91 14 152 80t61 156Z" />
            </svg>
            CropCare
        </div>
    </section>
    <section class="sidebar-container">
        <div class="logo-container">
        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#00c507"><path d="M342-80q-28 0-49-17t-28-44l-45-179h520l-45 179q-7 27-28 44t-49 17H342Zm138-560q0-90 61-156t152-80q5-1 9 1t8 5q4 3 5.5 7.5t.5 9.5q-11 79-64.5 137.5T520-644v84h280q17 0 28.5 11.5T840-520v80q0 33-23.5 56.5T760-360H200q-33 0-56.5-23.5T120-440v-80q0-17 11.5-28.5T160-560h280v-84q-78-13-131.5-71.5T244-853q-1-5 .5-9.5t5.5-7.5q4-3 8-5t9-1q91 14 152 80t61 156Z"/></svg>
            CropCare
        </div>
        <ul>
            <li><a href="home.php"><span class="material-symbols-outlined">home</span>Home</a></li>
            <li><a href="analytics.php"><span class="material-symbols-outlined">monitoring</span>Analytics</a></li> 
            <li><a href="history.php"><span class="material-symbols-outlined">history</span>History</a></li>
            <li><a href="profile.php"><span class="material-symbols-outlined">settings</span>Settings</a></li>
        </ul>
    </section>
        <div class="image-for-history-container">
            <div class="history-image-container">
                <img id="imagePreview" src="uploads/<?= htmlspecialchars($result['image']) ?>">
            </div>
        </div>
        <!-- ===================diseases information=================== -->
        <section class="sample-information-container">
            <p><?= $result['result'] ?></p>
        </section>
    </section>

    <!-- ===================navigation=================== -->
    <?php include_once("partials/navigation.php") ?>

</body>

</html>