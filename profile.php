<?php
session_name('cropcare_session');
session_start();
require 'db/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = :user_id");
$stmt->execute([":user_id" => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);


$error = "";
// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = :user_id");
$stmt->execute([':user_id' => $_SESSION['user_id']]);
$userData = $stmt->fetch(PDO::FETCH_ASSOC);

$user_fname = $userData['fname'];
$user_lname = $userData['lname'];
$user_name = $userData['username'];
$user_email = $userData['email'];

$error = "";
$usernameError = "";
$emailError = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);

    // Convert empty inputs to NULL
    $firstname = $firstname === "" ? NULL : $firstname;
    $lastname = $lastname === "" ? NULL : $lastname;

    // Check if username exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username AND user_id != :user_id");
    $stmt->execute([
        ':username' => $username,
        ':user_id' => $_SESSION['user_id']
    ]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if email exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email AND user_id != :user_id");
    $stmt->execute([
        ':email' => $email,
        ':user_id' => $_SESSION['user_id']
    ]);
    $userEmail = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $usernameError = "Username is already in use";
    } else if ($userEmail) {
        $usernameError = "Email already exists";
    } else {
        $stmt = $pdo->prepare("UPDATE users SET fname = :firstname, lname = :lastname, username = :username, email = :email
            WHERE user_id = :user_id");
        $stmt->execute([
            ':firstname' => $firstname,
            ':lastname' => $lastname,
            ':username' => $username,
            ':user_id' => $_SESSION['user_id'],
            ':email' => $email
        ]);

        header("Location: profile.php");
        exit;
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
    <style>
        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            display: none;
            justify-content: center;
            align-items: flex-end;
        }

        * {
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .close-modal {
            transition: transform 0.2s ease;
        }

        .close-modal:hover {
            transform: scale(1.2);
            color: #00c507;
        }

        .error {
            display: block;
            color: #ff4444;
            height: 0;
            overflow: hidden;
            transition: height 0.3s ease;
            margin-bottom: 0;
        }

        .error.show {
            height: 20px;
            margin-bottom: 15px;
        }

        .account-modal {
            background-color: white;
            width: 100%;
            max-height: 80vh;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            padding: 20px;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
            transform: translateY(100%);
            transition: transform 0.3s ease-out;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-overlay.active .account-modal {
            transform: translateY(0);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .modal-title {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
        }

        .save-btn {
            background-color: #00c507;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            width: 100%;
            font-size: 1rem;
            margin-top: 10px;
            cursor: pointer;
        }

        .save-btn:hover {
            background-color: #00a005;
        }

        /* Logout Confirmation Styles */
        .logout-confirm-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            display: none;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .logout-confirm-overlay.active {
            display: flex;
            opacity: 1;
        }
        
        .logout-confirm-dialog {
            background-color: white;
            width: 90%;
            max-width: 400px;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            transform: translateY(20px);
            transition: transform 0.3s ease;
        }
        
        .logout-confirm-overlay.active .logout-confirm-dialog {
            transform: translateY(0);
        }
        
        .logout-confirm-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logout-confirm-message {
            color: #555;
            margin-bottom: 25px;
            line-height: 1.5;
        }
        
        .logout-confirm-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        .logout-confirm-actions a {
            text-decoration: none;
        }
        
        .logout-confirm-btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            font-size: 0.95rem;
        }
        
        .logout-confirm-cancel {
            background-color: #f0f0f0;
            color: #333;
        }
        
        .logout-confirm-cancel:hover {
            background-color: #e0e0e0;
        }
        
        .logout-confirm-proceed {
            background-color: #e74c3c;
            color: white;
        }
        
        .logout-confirm-proceed:hover {
            background-color: #c0392b;
        }
        
        /* Logout Button Styles */
        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #e74c3c;
            margin: 20px;
            padding: 12px 20px;
            border-radius: 8px;
            background-color: rgba(231, 76, 60, 0.1);
            transition: all 0.2s ease;
            border: none;
            width: calc(100% - 40px);
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            cursor: pointer;
        }
        
        .logout-btn:hover {
            background-color: rgba(231, 76, 60, 0.2);
        }
    </style>
</head>

<body>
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

    <!-- Logout Confirmation Dialog -->
    <div class="logout-confirm-overlay" id="logoutConfirmDialog">
        <div class="logout-confirm-dialog">
            <div class="logout-confirm-title">
                Confirm Logout
            </div>
            <div class="logout-confirm-message">
                Are you sure you want to sign out of your account? You'll need to sign in again to access your data.
            </div>
            <div class="logout-confirm-actions">
                <button class="logout-confirm-btn logout-confirm-cancel" id="logoutCancelBtn">Cancel</button>
                <a href="logout.php" class="logout-confirm-btn logout-confirm-proceed">Sign Out</a>
            </div>
        </div>
    </div>

    <!-- Profile Container -->
    <section class="profile-container">
        <div class="profile-background"></div>

        <div class="image-info-container">
            <div class="image-container">
                <img src="resrources/default_profile.jpg" alt="">
            </div>
            <div class="info-container">
                <div class="username"><?= htmlspecialchars($user['username']) ?></div>
                <small><?= htmlspecialchars($user['email']) ?></small>
            </div>
        </div>

        <div class="settings-container">
            <div class="settings poppins-medium" id="accountSettingsBtn">
                <span class="material-symbols-outlined">
                    person
                </span>
                Update Account
            </div>
            <a href="faq.php" class="settings poppins-medium">
                <span class="material-symbols-outlined">
                    live_help
                </span>
                Frequently Asked Questions
            </a>
            <a href="message-us.php" class="settings poppins-medium">
                <span class="material-symbols-outlined">
                    forum
                </span>
                Get In Touch With Us
            </a>
            <a href="terms-of-use.php" class="settings poppins-medium">
                <span class="material-symbols-outlined">
                    policy
                </span>
                Terms Of Use
            </a>
        </div>

        <button class="logout-btn" id="logoutBtn">
            <span class="material-symbols-outlined">
                logout
            </span>
            Sign Out
        </button>
    </section>

    <!-- Navigation -->
    <div class="navigation">

        <a href="home.php" class="nav-item">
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

        <a href="profile.php" class="nav-item active">
            <span class="material-symbols-outlined">
                settings
            </span>
            <div class="text">
                Settings
            </div>
        </a>

    </div>

    <!-- Account Modal -->
    <div class="modal-overlay" id="accountModal">
        <div class="account-modal">
            <div class="modal-header">
                <div class="modal-title">Update Account </div>
                <button class="close-modal" id="closeModal">&times;</button>
            </div>
            <form method="POST" id="accountForm">
                <div class="form-group">
                    <label for="firstName">First Name</label>
                    <input type="text" id="firstName" name="firstname" value="<?= htmlspecialchars($user['fname']) ?>" placeholder="Enter Firstname">
                </div>
                <small></small>
                <div class="form-group">
                    <label for="lastName">Last Name</label>
                    <input type="text" id="lastName" name="lastname" value="<?= htmlspecialchars($user['lname']) ?>" placeholder="Enter lastname">
                </div>
                <small></small>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
                </div>
                <small class="error"><?= $usernameError; ?></small>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
                <small class="error"><?= $emailError; ?></small>
                <button type="submit" class="save-btn">Save Changes</button>
            </form>
        </div>
    </div>

    <script>
        // Account Modal Functionality
        const accountSettingsBtn = document.getElementById('accountSettingsBtn');
        const accountModal = document.getElementById('accountModal');
        const closeModal = document.getElementById('closeModal');
        const accountForm = document.getElementById('accountForm');

        accountSettingsBtn.addEventListener('click', function(e) {
            e.preventDefault();
            accountModal.style.display = 'flex';
            setTimeout(() => {
                accountModal.classList.add('active');
            }, 10);
            document.body.style.overflow = 'hidden';
        });

        function closeModalFunction() {
            accountModal.classList.remove('active');
            setTimeout(() => {
                accountModal.style.display = 'none';
                document.body.style.overflow = '';
            }, 300);
        }

        closeModal.addEventListener('click', closeModalFunction);

        accountModal.addEventListener('click', function(e) {
            if (e.target === accountModal) {
                closeModalFunction();
            }
        });

        // Logout Confirmation Functionality
        const logoutBtn = document.getElementById('logoutBtn');
        const logoutConfirmDialog = document.getElementById('logoutConfirmDialog');
        const logoutCancelBtn = document.getElementById('logoutCancelBtn');
        
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            logoutConfirmDialog.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
        
        logoutCancelBtn.addEventListener('click', function() {
            logoutConfirmDialog.classList.remove('active');
            document.body.style.overflow = '';
        });
        
        logoutConfirmDialog.addEventListener('click', function(e) {
            if (e.target === logoutConfirmDialog) {
                logoutConfirmDialog.classList.remove('active');
                document.body.style.overflow = '';
            }
        });

        // Form Input Animations
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.form-group input');
            inputs.forEach((input, index) => {
                input.style.transitionDelay = `${index * 0.05}s`;
            });
            
            <?php if (!empty($usernameError)): ?>
                const errorElement = document.querySelector('.error');
                errorElement.classList.add('show');
            <?php endif; ?>
        });

        accountForm.addEventListener('submit', function(e) {
            const saveBtn = this.querySelector('.save-btn');
            saveBtn.textContent = 'Saving...';
            saveBtn.style.backgroundColor = '#008a05';
        });

        document.querySelectorAll(".expandableText").forEach(element => {
            element.addEventListener("click", function() {
                this.classList.toggle("expanded");
            });
        });
    </script>
</body>
</html>