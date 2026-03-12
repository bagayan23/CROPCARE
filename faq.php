<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CropCare</title>
    <link rel="icon" type="image/svg+xml" href="resrources/logo.svg">
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #00c507;
            --primary-dark: #00a005;
            --primary-light: #e5ffe6;
            --text-color: #333;
            --light-gray: #f8f8f8;
            --white: #ffffff;
            --border-radius: 16px;
            --border-radius-sm: 12px;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-gray);
            padding: 30px;
            color: var(--text-color);
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 10px;
        }

        h1 {
            font-size: 24px;
            font-weight: 600;
            color: var(--text-color);
            margin-bottom: 5px;
        }

        .subtitle {
            color: #666;
            font-size: 16px;
        }

        .faq-container {
            background: var(--white);
            border-radius: var(--border-radius);
            overflow: hidden;
            margin-bottom: 30px;
            box-shadow: var(--shadow);
        }

        .faq-section {
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 20px;
        }

        .faq-section:last-child {
            border-bottom: none;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--primary-dark);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .section-title .material-symbols-outlined {
            margin-right: 10px;
            font-size: 22px;
        }

        .faq-item {
            background: var(--light-gray);
            border-radius: var(--border-radius-sm);
            margin-bottom: 15px;
            overflow: hidden;
            transition: var(--transition);
        }

        .faq-item:last-child {
            margin-bottom: 0;
        }

        .faq-question {
            padding: 18px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
        }

        .faq-question:hover {
            background: rgba(0, 197, 7, 0.05);
        }

        .faq-question .material-symbols-outlined {
            font-size: 20px;
            color: var(--primary-color);
            transition: var(--transition);
        }

        .faq-answer {
            padding: 0 20px;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease, padding 0.4s ease;
            font-size: 15px;
            color: #555;
            line-height: 1.7;
        }

        .faq-item.active .faq-question {
            color: var(--primary-dark);
        }

        .faq-item.active .faq-question .material-symbols-outlined {
            transform: rotate(180deg);
        }

        .faq-item.active .faq-answer {
            padding: 0 20px 20px;
            max-height: 500px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            padding: 12px 20px;
            background: var(--white);
            color: var(--primary-dark);
            border-radius: var(--border-radius-sm);
            text-decoration: none;
            font-weight: 500;
            box-shadow: var(--shadow);
            transition: var(--transition);
            margin-top: 20px;
        }

        .back-btn:hover {
            background: var(--primary-light);
        }

        .back-btn .material-symbols-outlined {
            margin-right: 8px;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .faq-question {
                padding: 15px;
            }

            .faq-answer {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">CropCare</div>
            <h1>Frequently Asked Questions</h1>
            <p class="subtitle">Find answers to common questions about our plant monitoring system</p>
        </header>

        <div class="faq-container">
            <div class="faq-section">
                <div class="section-title">
                    <span class="material-symbols-outlined">help</span>
                    General Questions
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        What is CropCare?
                        <span class="material-symbols-outlined">expand_more</span>
                    </div>
                    <div class="faq-answer">
                        <p>CropCare is a web-based plant monitoring system that helps you track your plants' health both indoors and outdoors. Our system uses smart sensors to monitor environmental conditions and AI-powered image analysis to detect plant diseases.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        How does CropCare work?
                        <span class="material-symbols-outlined">expand_more</span>
                    </div>
                    <div class="faq-answer">
                        <p>Our system consists of three main components:</p>
                        <ol>
                            <li>Smart sensors that monitor soil moisture, light levels, temperature, and humidity</li>
                            <li>A web application that displays real-time plant data and health status</li>
                            <li>AI-powered disease detection that analyzes plant photos for early signs of problems</li>
                        </ol>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        What plants are supported?
                        <span class="material-symbols-outlined">expand_more</span>
                    </div>
                    <div class="faq-answer">
                        <p>CropCare supports a wide variety of plants including:</p>
                        <ul>
                            <li>Houseplants (Monstera, Pothos, Snake Plants, etc.)</li>
                            <li>Vegetables and herbs (Tomatoes, Basil, Lettuce)</li>
                            <li>Flowering plants (Roses, Orchids, Petunias)</li>
                            <li>Outdoor garden plants and shrubs</li>
                        </ul>
                        <p>Our AI disease detection works with most common plant species.</p>
                    </div>
                </div>
            </div>

            <div class="faq-section">
                <div class="section-title">
                    <span class="material-symbols-outlined">devices</span>
                    Sensors & Setup
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        How do I set up my CropCare sensors?
                        <span class="material-symbols-outlined">expand_more</span>
                    </div>
                    <div class="faq-answer">
                        <p>Setting up your sensors is easy:</p>
                        <ol>
                            <li>Log in to your CropCare web application</li>
                            <li>Place sensors in your plant's soil or nearby growing area</li>
                            <li>Register each sensor in your dashboard</li>
                            <li>Configure your plant profiles with species information</li>
                            <li>Start monitoring your plants' data in real-time</li>
                        </ol>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        How do the sensors connect to the web app?
                        <span class="material-symbols-outlined">expand_more</span>
                    </div>
                    <div class="faq-answer">
                        <p>Our sensors use WiFi or Bluetooth to connect to your home network and transmit data to our cloud platform. This allows you to access your plant data from anywhere through our web application.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        How often do sensors need maintenance?
                        <span class="material-symbols-outlined">expand_more</span>
                    </div>
                    <div class="faq-answer">
                        <p>Our outdoor-rated sensors are designed for continuous use with minimal maintenance:</p>
                        <ul>
                            <li>Battery life: 12+ months (depending on reporting frequency)</li>
                            <li>Weather-resistant design for outdoor use</li>
                            <li>Automatic calibration for long-term accuracy</li>
                        </ul>
                        <p>The web app will alert you when any maintenance is required.</p>
                    </div>
                </div>
            </div>

            <div class="faq-section">
                <div class="section-title">
                    <span class="material-symbols-outlined">science</span>
                    AI Disease Detection
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        How does the disease detection work?
                        <span class="material-symbols-outlined">expand_more</span>
                    </div>
                    <div class="faq-answer">
                        <p>Our AI analyzes photos of your plants to identify potential health issues:</p>
                        <ol>
                            <li>Upload a clear photo of your plant through the web app</li>
                            <li>Our system analyzes leaf color, texture, and patterns</li>
                            <li>Within seconds, you receive a diagnosis with confidence rating</li>
                            <li>The app provides treatment recommendations if issues are found</li>
                        </ol>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        What diseases can it detect?
                        <span class="material-symbols-outlined">expand_more</span>
                    </div>
                    <div class="faq-answer">
                        <p>Our system can identify numerous common plant diseases including:</p>
                        <ul>
                            <li>Fungal infections (powdery mildew, rust)</li>
                            <li>Bacterial diseases (leaf spot, blight)</li>
                            <li>Pest damage (spider mites, aphids)</li>
                            <li>Nutrient deficiencies</li>
                            <li>Water stress symptoms</li>
                        </ul>
                        <p>We continuously train our AI model to recognize more conditions.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        How accurate is the disease detection?
                        <span class="material-symbols-outlined">expand_more</span>
                    </div>
                    <div class="faq-answer">
                        <p>Our current AI model has an accuracy rate of 92% for common diseases when provided with clear, well-lit photos. For best results:</p>
                        <ul>
                            <li>Take photos in natural light</li>
                            <li>Focus on affected areas</li>
                            <li>Include multiple angles if possible</li>
                            <li>Update your plant species information in the app</li>
                        </ul>
                        <p>We recommend confirming serious diagnoses with a horticultural expert.</p>
                    </div>
                </div>
            </div>

            <div class="faq-section">
                <div class="section-title">
                    <span class="material-symbols-outlined">water_drop</span>
                    Plant Monitoring
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        What parameters do you monitor?
                        <span class="material-symbols-outlined">expand_more</span>
                    </div>
                    <div class="faq-answer">
                        <p>Our sensors track multiple environmental factors:</p>
                        <ul>
                            <li>Soil moisture at root level</li>
                            <li>Light intensity and duration</li>
                            <li>Air temperature and humidity</li>
                            <li>Soil temperature</li>
                            <li>Nutrient levels (in advanced models)</li>
                        </ul>
                        <p>All data is logged and visualized in your dashboard.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        Can I monitor multiple plants?
                        <span class="material-symbols-outlined">expand_more</span>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! The CropCare system supports monitoring unlimited plants:</p>
                        <ul>
                            <li>Add multiple sensors to your account</li>
                            <li>Organize plants by location or type</li>
                            <li>Set custom alerts for each plant</li>
                            <li>Compare conditions across your garden or greenhouse</li>
                        </ul>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        Do you offer historical data analysis?
                        <span class="material-symbols-outlined">expand_more</span>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, your CropCare dashboard includes:</p>
                        <ul>
                            <li>Trend graphs showing parameter changes over time</li>
                            <li>Custom date range selection</li>
                            <li>Correlation analysis between different factors</li>
                            <li>Exportable reports for detailed review</li>
                            <li>Growth tracking for measurable results</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <a href="profile.php" class="back-btn">
            <span class="material-symbols-outlined">arrow_back</span>
            Back to Dashboard
        </a>
    </div>

    <script>
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const item = question.parentNode;
                item.classList.toggle('active');
                
                // Close other open items in the same section
                const section = item.parentNode;
                section.querySelectorAll('.faq-item').forEach(otherItem => {
                    if (otherItem !== item && otherItem.classList.contains('active')) {
                        otherItem.classList.remove('active');
                    }
                });
            });
        });
    </script>
</body>
</html>