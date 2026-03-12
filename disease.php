<?php
session_name('cropcare_session');
session_start();
require 'db/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$response = "";
$isPlant = true;
$hasResults = false;
$showNotification = false;
$notificationMessage = "";
$notificationType = "";

$disease_name = "Unknown";
$image_path = "";
$apiKey = "AIzaSyBaFAv4QMf5gAJ2rUg3WzjhFcGUDT1rIBc";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['imageUpload'])) {
    $hasResults = true;
    $prompt = "Analyze this image carefully. If it's a plant, identify any visible diseases or health issues, also provide confidence level of each identified disease out of 100%. and provide disease symptoms, solutions, preventions. also include other diseases with confidence level. Format your response with each disease clearly separated, showing the confidence percentage prominently. If not, simply respond with 'This doesn't appear to be a plant. Please upload a clear image of a plant or crop for analysis.' if it's too blurry or too pixelated, respond with 'The image quality of the provided photo is low, please provide a much cleaere image.'";

    $imageFile = $_FILES['imageUpload']['tmp_name'];
    $imageName = $_FILES['imageUpload']['name'];
    $mimeType = mime_content_type($imageFile);

    if (!in_array($mimeType, ['image/jpeg', 'image/png'])) {
        $response = "Only JPEG and PNG images are supported.";
        $showNotification = true;
        $notificationMessage = $response;
        $notificationType = "error";
        $isPlant = false;
    } else {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $uniqueName = time() . '_' . basename($imageName);
        $image_path = $uploadDir . $uniqueName;

        move_uploaded_file($imageFile, $image_path);

        $imageData = base64_encode(file_get_contents($image_path));

        $postData = [
            "contents" => [[
                "parts" => [
                    ["text" => $prompt],
                    [
                        "inlineData" => [
                            "mimeType" => $mimeType,
                            "data" => $imageData
                        ]
                    ]
                ]
            ]],
        ];

        $jsonData = json_encode($postData);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://generativelanguage.googleapis.com/v1/models/gemini-1.5-flash:generateContent?key=$apiKey");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        $result = curl_exec($ch);
        curl_close($ch);

        if (curl_errno($ch)) {
            $response = "Error analyzing image: " . curl_error($ch);
            $showNotification = true;
            $notificationMessage = $response;
            $notificationType = "error";
            $isPlant = false;
        } else {
            $decoded = json_decode($result, true);
            if (isset($decoded['candidates'][0]['content']['parts'][0]['text'])) {
                $response = trim($decoded['candidates'][0]['content']['parts'][0]['text']);

                // First convert **bold** text to <strong> tags
                $formattedResponse = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $response);

                // Convert confidence percentages to styled elements
                $formattedResponse = preg_replace('/(\d{1,3})% confidence/', '<span class="confidence-pill">$1% confidence</span>', $formattedResponse);

                // Split the response into disease sections (assuming each disease is separated by two newlines)
                $diseaseSections = preg_split('/(\n\s*){2,}/', $formattedResponse);

                $output = '';
                foreach ($diseaseSections as $section) {
                    $section = trim($section);
                    if (empty($section)) continue;

                    // Check if this section is a disease with percentage
                    if (preg_match('/<span class="confidence-pill">/', $section)) {
                        // This is a disease section - wrap it in an accordion
                        $output .= '<div class="disease-accordion">';
                        $output .= '<button class="disease-accordion-header">';

                        // Extract the first line as the disease title
                        $lines = explode("\n", $section);
                        $title = array_shift($lines);
                        $details = implode("\n", $lines);

                        $output .= $title;
                        $output .= '<span class="material-symbols-outlined accordion-icon">expand_more</span>';
                        $output .= '</button>';
                        $output .= '<div class="disease-accordion-content">';
                        $output .= nl2br($details); // Convert newlines to <br> tags for the content
                        $output .= '</div>';
                        $output .= '</div>';
                    } else {
                        // Regular content (not a disease section)
                        $output .= '<div class="general-info">' . nl2br($section) . '</div>';
                    }
                }

                $formattedResponse = $output;

                $notPlantMessage = "This doesn't appear to be a plant. Please upload a clear image of a plant or crop for analysis.";
                $blurryImageMessage = "The image quality of the provided photo is low, please provide a much clearer image.";

                if ($response === $notPlantMessage || $response === $blurryImageMessage) {
                    $isPlant = false;
                    $showNotification = true;
                    $notificationMessage = $response;
                    $notificationType = "error";
                    $disease_name = "Not a Plant or Blurry Image";
                } else {
                    // Try to find specific disease category based on keywords
                    if (preg_match('/fungal/i', $response)) {
                        $disease_name = "Fungal Disease";
                    } elseif (preg_match('/bacterial/i', $response)) {
                        $disease_name = "Bacterial Disease";
                    } elseif (preg_match('/viral/i', $response)) {
                        $disease_name = "Viral Disease";
                    } elseif (preg_match('/nutrient deficiency/i', $response)) {
                        $disease_name = "Nutrient Deficiency";
                    } elseif (preg_match('/healthy/i', $response)) {
                        $disease_name = "Healthy Plant";
                    } elseif (preg_match('/pest|insect/i', $response)) {
                        $disease_name = "Pest Damage";
                    } else {
                        // Use a generic default if no match
                        $disease_name = "Uncategorized Plant Issue";
                    }

                    // Save to database
                    try {
                        $stmt = $pdo->prepare("INSERT INTO disease_result (name, result, image, user_id) VALUES (:name, :result, :image, :user_id)");
                        $stmt->execute([
                            ':name' => $disease_name,
                            ':result' => $formattedResponse,
                            ':image' => $uniqueName,
                            ':user_id' => $_SESSION['user_id']
                        ]);
                    } catch (PDOException $e) {
                        $showNotification = true;
                        $notificationMessage = "Database Error: " . $e->getMessage();
                        $notificationType = "error";
                    }

                    $isPlant = true;
                    $showNotification = false;
                }
            } else {
                $response = "Error: Could not analyze the image. Please try again.";
                $showNotification = true;
                $notificationMessage = $response;
                $notificationType = "error";
                $isPlant = false;
            }
        }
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
        /* Disease Accordion Styles */
        .disease-accordion {
            margin-bottom: 15px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            background: #f9f9f9;
            border-left: 4px solid #4CAF50;
        }

        .disease-accordion-header {
            width: 100%;
            padding: 15px 20px;
            text-align: left;
            background: #f9f9f9;
            border: none;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            font-size: 1.1rem;
            color: #333;
            transition: background 0.3s ease;
        }

        .disease-accordion-header:hover {
            background: #f0f0f0;
        }

        .accordion-icon {
            transition: transform 0.3s ease;
            font-size: 1.5rem;
        }

        .disease-accordion-header.active .accordion-icon {
            transform: rotate(180deg);
        }

        .disease-accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background: white;
            padding: 0 20px;
        }

        .disease-accordion-content.active {
            max-height: 2000px;
            /* Adjust based on your content */
            padding: 0 20px 20px 20px;
        }

        .confidence-pill {
            background: #4CAF50;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-left: 10px;
            display: inline-block;
        }

        .general-info {
            margin-bottom: 20px;
            line-height: 1.6;
            padding: 15px;
            background: #f5f5f5;
            border-radius: 8px;
            position: relative;
            max-height: 150px;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .general-info.expanded {
            max-height: none;
        }

        .see-more-btn {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            padding: 20px 0 10px;
            background: linear-gradient(rgba(245, 245, 245, .9));
            color: #4CAF50;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .general-info.expanded .see-more-btn {
            position: relative;
            margin-top: 5px;
            background: none;
            padding: 10px 0;
        }

        .see-more-btn:hover {
            text-decoration: underline;
        }

        /* Analyzing Animation Styles */
        /* Beautiful Scanning Animation */
        .analyzing-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.92);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            backdrop-filter: blur(3px);
        }

        .analyzing-container {
            width: 300px;
            height: 300px;
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .analyzing-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.7;
            filter: grayscale(30%);
        }

        .scanning-line {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(to right,
                    rgba(76, 175, 80, 0),
                    rgba(76, 175, 80, 0.8),
                    rgba(76, 175, 80, 0));
            box-shadow: 0 2px 10px rgba(76, 175, 80, 0.5);
            animation: scan 2.5s ease-in-out infinite;
        }

        @keyframes scan {
            0% {
                top: 0;
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                top: 100%;
                opacity: 0;
            }
        }

        .analyzing-progress {
            width: 100%;
            height: 6px;
            background: #e0e0e0;
            border-radius: 3px;
            margin-top: 30px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(to right, #4CAF50, #8BC34A);
            border-radius: 3px;
            animation: progress 2.4s ease-in-out infinite;
        }

        @keyframes progress {
            0% {
                width: 0%;
            }

            70% {
                width: 100%;
            }

            100% {
                width: 100%;
            }
        }

        .analyzing-text {
            margin-top: 25px;
            font-size: 1.2rem;
            color: #444;
            font-weight: 500;
            text-align: center;
        }

        .analyzing-dots::after {
            content: '';
            animation: dots 1.5s steps(5, end) infinite;
        }

        @keyframes dots {

            0%,
            20% {
                content: '.';
            }

            40% {
                content: '..';
            }

            60% {
                content: '...';
            }

            80%,
            100% {
                content: '';
            }
        }
    </style>
</head>

<body>
    <?php include_once("partials/header.php") ?>

    <div class="plant-disease-upload">
        <!-- Notification Container -->
        <div id="notificationContainer"></div>

        <!-- Upload Form -->
        <form action="" class="form-analyze" method="post" enctype="multipart/form-data">
            <div class="image-preview" id="imagePreviewContainer">
                <img id="previewImage" src="" alt="Preview">
                <button type="button" class="remove-image" id="removeImageBtn">×</button>
                <label for="imageUpload" id="uploadLabel">
                    <div class="label-container">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#666666">
                            <path d="M480-480ZM200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h280q17 0 28.5 11.5T520-800q0 17-11.5 28.5T480-760H200v560h560v-280q0-17 11.5-28.5T800-520q17 0 28.5 11.5T840-480v280q0 33-23.5 56.5T760-120H200Zm40-160h480L570-480 450-320l-90-120-120 160Zm440-400h-40q-17 0-28.5-11.5T600-720q0-17 11.5-28.5T640-760h40v-40q0-17 11.5-28.5T720-840q17 0 28.5 11.5T760-800v40h40q17 0 28.5 11.5T840-720q0 17-11.5 28.5T800-680h-40v40q0 17-11.5 28.5T720-600q-17 0-28.5-11.5T680-640v-40Z" />
                        </svg>
                        Upload a photo
                    </div>
                </label>
            </div>
            <input type="file" id="imageUpload" name="imageUpload" accept="image/*">
            <button type="submit" id="analyzeBtn" disabled>Analyze Crop</button>
        </form>

        <?php if (!empty($response) && $isPlant): ?>
            <div class="analysis-results <?php echo $isPlant ? 'plant-detected' : 'not-plant'; ?>">
                <h1>Analysis Results</h1>
                <div class="sent-image-container">
                    <img class="sent-image" id="sentImage" src="uploads/<?= $uniqueName ?>">
                </div>
                <div class="result-content">
                    <?= $formattedResponse; ?>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const accordionHeaders = document.querySelectorAll('.disease-accordion-header');

                    accordionHeaders.forEach(header => {
                        header.addEventListener('click', function() {
                            // Toggle active class on header
                            this.classList.toggle('active');

                            // Get the content element
                            const content = this.nextElementSibling;

                            // Toggle active class on content
                            content.classList.toggle('active');
                        });
                    });
                });
            </script>
        <?php endif; ?>

        <?php if (!$hasResults): ?>
            <div class="diagnose-tips-container">
                <h1>Important Notes</h1>
                <ul>
                    <li>Make sure the uploaded file is an image file (jpeg, jpg, png)</li>
                    <li>The maximum file upload is 5mb</li>
                    <li>Make sure the camera is properly focused on the crop damage</li>
                    <li>Make sure the crop is clearly visible and it's not too dark or too bright</li>
                    <li>Get close to the crop and make sure to fit the crop damage within the frame</li>
                    <li>Make sure the image quality is good and not pixelated</li>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <?php include_once("partials/navigation.php") ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const imageUpload = document.getElementById('imageUpload');
            const previewImage = document.getElementById('previewImage');
            const removeImageBtn = document.getElementById('removeImageBtn');
            const uploadLabel = document.getElementById('uploadLabel');
            const imagePreviewContainer = document.getElementById('imagePreviewContainer');
            const analyzeBtn = document.getElementById('analyzeBtn');
            const notificationContainer = document.getElementById('notificationContainer');

            // Function to show notification
            function showNotification(message, type = 'error') {
                const notification = document.createElement('div');
                notification.className = `notification-popup ${type}`;
                notification.innerHTML = `
                    ${message}
                    <span class="close-btn" onclick="this.parentElement.remove()">×</span>
                `;

                notificationContainer.appendChild(notification);

                // Trigger the show animation
                setTimeout(() => {
                    notification.classList.add('show');
                }, 10);

                // Auto-remove after 5 seconds
                setTimeout(() => {
                    notification.classList.remove('show');
                    setTimeout(() => {
                        notification.remove();
                    }, 300);
                }, 5000);
            }

            // Show PHP-generated notification if needed
            <?php if ($showNotification): ?>
                showNotification("<?php echo addslashes($notificationMessage); ?>", "<?php echo $notificationType; ?>");
            <?php endif; ?>

            imageUpload.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Check file size (5MB limit)
                    if (file.size > 10 * 1024 * 1024) {
                        showNotification("File is too large. Maximum size is 10MB.", "error");
                        this.value = ''; // Clear the file input
                        return;
                    }

                    // Check file type
                    const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                    if (!validTypes.includes(file.type)) {
                        showNotification("Only JPEG and PNG images are supported.", "error");
                        this.value = ''; // Clear the file input
                        return;
                    }

                    const reader = new FileReader();

                    reader.onload = function(event) {
                        previewImage.src = event.target.result;
                        previewImage.style.display = 'block';
                        uploadLabel.style.display = 'none';
                        removeImageBtn.style.display = 'flex';
                        imagePreviewContainer.style.border = 'none';
                        analyzeBtn.disabled = false;
                    }

                    reader.readAsDataURL(file);
                }
            });

            removeImageBtn.addEventListener('click', function() {
                previewImage.src = '';
                previewImage.style.display = 'none';
                uploadLabel.style.display = 'block';
                removeImageBtn.style.display = 'none';
                imageUpload.value = '';
                imagePreviewContainer.style.border = '2px dashed #ccc';
                analyzeBtn.disabled = true;
            });
        });
    </script>
    <script>
        // General info see more/less functionality
        document.querySelectorAll('.general-info').forEach(info => {
            if (info.scrollHeight > 200) {
                const seeMoreBtn = document.createElement('div');
                seeMoreBtn.className = 'see-more-btn';
                seeMoreBtn.textContent = 'See More';
                info.appendChild(seeMoreBtn);

                seeMoreBtn.addEventListener('click', function() {
                    info.classList.toggle('expanded');
                    seeMoreBtn.textContent = info.classList.contains('expanded') ?
                        'See Less' : 'See More';
                });
            }
        });

        // Modify your form submit event listener
        document.querySelector('.form-analyze').addEventListener('submit', function(e) {
            const overlay = document.getElementById('analyzingOverlay');
            const previewImg = document.getElementById('analyzingPreview');
            const fileInput = document.getElementById('imageUpload');

            // Show the selected image in the analyzing preview
            if (fileInput.files && fileInput.files[0]) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    previewImg.src = event.target.result;
                    overlay.style.display = 'flex';
                }
                reader.readAsDataURL(fileInput.files[0]);
            } else {
                overlay.style.display = 'flex';
            }
        });

        // Keep your existing hide logic
        <?php if ($showNotification || ($hasResults && $isPlant)): ?>
            document.getElementById('analyzingOverlay').style.display = 'none';
        <?php endif; ?>
    </script>
    <div class="analyzing-overlay" id="analyzingOverlay" style="display: none;">
        <div class="analyzing-container">
            <img class="analyzing-preview" id="analyzingPreview" src="">
            <div class="scanning-line"></div>
        </div>
        <div class="analyzing-progress">
            <div class="progress-bar"></div>
        </div>
        <div class="analyzing-text">Scanning your photo<span class="analyzing-dots"></span></div>
    </div>
</body>

</html>