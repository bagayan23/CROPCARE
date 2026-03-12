<?php
session_name('cropcare_session');
session_start();
require 'db/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['confirm_delete']) && $_POST['confirm_delete'] === 'yes') {
        if (isset($_POST['disease_id'])) {
            $disease_id = trim($_POST['disease_id']);
            $stmt = $pdo->prepare("DELETE FROM disease_result WHERE disease_result_id = :disease_result_id");
            $stmt->execute([':disease_result_id' => $disease_id]);
        } elseif (isset($_POST['id-delete-all'])) {
            $user_id = trim($_POST['id-delete-all']);
            $stmt = $pdo->prepare("DELETE FROM disease_result WHERE user_id = :user_id");
            $stmt->execute([':user_id' => $user_id]);
        }
    }
    
    header("location: history.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM disease_result WHERE user_id = :user_id ORDER BY created_at DESC");
$stmt->execute([':user_id' => $_SESSION['user_id']]);
$histories = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        /* Confirmation Dialog Styles */
        .confirmation-dialog {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .dialog-content {
            background-color: white;
            padding: 2rem;
            border-radius: 12px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            animation: fadeIn 0.3s ease;
        }
        
        .dialog-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #333;
        }
        
        .dialog-message {
            margin-bottom: 1.5rem;
            color: #555;
            line-height: 1.5;
        }
        
        .dialog-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }
        
        .dialog-btn {
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .dialog-btn-cancel {
            background-color: #f0f0f0;
            color: #333;
            font-size: 16px;
            border: none;
        }
        
        .dialog-btn-cancel:hover {
            background-color: #e0e0e0;
        }
        
        .dialog-btn-confirm {
            font-size: 16px;
            background-color: #e74c3c;
            color: white;
            border: 1px solid #c0392b;
        }
        
        .dialog-btn-confirm:hover {
            background-color: #c0392b;
        }
        
        .delete-all-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 5px 10px;
            background-color: #e74c3c;
            color: white;
            border-radius: 8px;
            transition: all 0.2s ease;
            border: none;
        }
        
        .delete-all-btn:hover {
            background-color: #c0392b;
            transform: translateY(-2px);
        }
        
        .delete-icon button {
            background: none;
            border: none;
            cursor: pointer;
            color: #e74c3c;
            transition: all 0.2s ease;
            padding: 0.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .delete-icon button:hover {
            background-color: rgba(231, 76, 60, 0.1);
            transform: scale(1.1);
        }
    </style>
</head>

<body>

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

    <!-- Confirmation Dialog for Single Delete -->
    <div class="confirmation-dialog" id="deleteDialog">
        <div class="dialog-content">
            <div class="dialog-title">Confirm Deletion</div>
            <div class="dialog-message">Are you sure you want to delete this record? This action cannot be undone.</div>
            <div class="dialog-actions">
                <button class="dialog-btn dialog-btn-cancel" id="cancelDelete">Cancel</button>
                <form method="POST" id="deleteForm">
                    <input type="hidden" name="disease_id" id="deleteDiseaseId">
                    <input type="hidden" name="confirm_delete" value="yes">
                    <button type="submit" class="dialog-btn dialog-btn-confirm">Delete</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Confirmation Dialog for Delete All -->
    <div class="confirmation-dialog" id="deleteAllDialog">
        <div class="dialog-content">
            <div class="dialog-title">Confirm Delete All</div>
            <div class="dialog-message">Are you sure you want to delete all your history records? This action cannot be undone.</div>
            <div class="dialog-actions">
                <button class="dialog-btn dialog-btn-cancel" id="cancelDeleteAll">Cancel</button>
                <form method="POST" id="deleteAllForm">
                    <input type="hidden" name="id-delete-all" value="<?= $_SESSION['user_id'] ?>">
                    <input type="hidden" name="confirm_delete" value="yes">
                    <button type="submit" class="dialog-btn dialog-btn-confirm">Delete All</button>
                </form>
            </div>
        </div>
    </div>

    <!-- ===================navigation=================== -->
    <section class="history">
        <div class="history-header">
            <div class="icon-text">
                <span class="material-symbols-outlined">
                    history
                </span>
                History
            </div>
            <?php if (!empty($histories)) : ?>
                <button class="delete-all-btn" id="deleteAllBtn">
                    <span class="material-symbols-outlined">
                        delete
                    </span>
                    Delete All
                </button>
            <?php endif ?>
        </div>

        <div class="cards-container">
            <?php if (!empty($histories)) : ?>
                <?php foreach ($histories as $history) : ?>
                    <div class="card">
                        <div class="delete-icon">
                            <button type="button" class="delete-btn" data-id="<?= htmlspecialchars($history['disease_result_id']) ?>">
                                <span class="material-symbols-outlined">
                                    close
                                </span>
                            </button>
                        </div>

                        <div class="date poppins-semibold"><?= htmlspecialchars(date('F j, Y', strtotime($history['created_at']))) ?></div>
                        <div class="card-container">
                            <div class="img-container">
                                <img src="uploads/<?= htmlspecialchars($history['image']) ?>" alt="">
                            </div>
                            <a href="history-page.php?id=<?= htmlspecialchars($history['disease_result_id']) ?>" class="text-container">
                                <div class="disease-description"><?= ($history['result']) ?></div>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="no-history-container">
                    <p class="poppins-medium">Why So Empty?</p>
                    <div class="img-container">
                        <img src="resrources/lazy-cat.png" alt="">
                    </div>
                </div>
            <?php endif; ?>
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

        <a href="analytics.php" class="nav-item">
            <span class="material-symbols-outlined">
                monitoring
            </span>
            <div class="text">
                Analytics
            </div>
        </a>

        <a href="history.php" class="nav-item active">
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
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Single delete functionality
            const deleteButtons = document.querySelectorAll('.delete-btn');
            const deleteDialog = document.getElementById('deleteDialog');
            const cancelDelete = document.getElementById('cancelDelete');
            const deleteForm = document.getElementById('deleteForm');
            const deleteDiseaseId = document.getElementById('deleteDiseaseId');
            
            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const diseaseId = this.getAttribute('data-id');
                    deleteDiseaseId.value = diseaseId;
                    deleteDialog.style.display = 'flex';
                });
            });
            
            cancelDelete.addEventListener('click', function() {
                deleteDialog.style.display = 'none';
            });
            
            // Delete All functionality
            const deleteAllBtn = document.getElementById('deleteAllBtn');
            const deleteAllDialog = document.getElementById('deleteAllDialog');
            const cancelDeleteAll = document.getElementById('cancelDeleteAll');
            
            if (deleteAllBtn) {
                deleteAllBtn.addEventListener('click', function() {
                    deleteAllDialog.style.display = 'flex';
                });
            }
            
            cancelDeleteAll.addEventListener('click', function() {
                deleteAllDialog.style.display = 'none';
            });
            
            // Close dialogs when clicking outside
            window.addEventListener('click', function(event) {
                if (event.target === deleteDialog) {
                    deleteDialog.style.display = 'none';
                }
                if (event.target === deleteAllDialog) {
                    deleteAllDialog.style.display = 'none';
                }
            });
        });
    </script>
    <script src="script.js"></script>
</body>

</html>