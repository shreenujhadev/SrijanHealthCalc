<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SrijanHealthCalc</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="nav-brand">SrijanHealthCalc</a>
        <div class="nav-links">
            <span style="font-weight: 500; margin-right: 10px;"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <button class="theme-toggle-btn">🌙 Dark Mode</button>
            <a href="logout.php"><button class="btn-secondary">Logout</button></a>
        </div>
    </nav>

    <main class="dashboard-content">
        <div class="dashboard-header">
            <h2>Health Dashboard</h2>
            <p>Adjust the sliders below to calculate your BMI and generate your personalized analysis.</p>
        </div>

        <div class="calculator-simple-wrapper">
            <!-- Inputs -->
            <form id="calc-form" class="simple-form">
                <div class="slider-group">
                    <div class="slider-header">
                        <label for="weight">Weight (kg)</label>
                        <input type="number" id="weight-num" value="75" min="20" max="200" required>
                    </div>
                    <input type="range" id="weight-range" min="20" max="200" value="75" class="interactive-slider">
                </div>

                <div class="slider-group">
                    <div class="slider-header">
                        <label for="height">Height (cm)</label>
                        <input type="number" id="height-num" value="175" min="100" max="250" required>
                    </div>
                    <input type="range" id="height-range" min="100" max="250" value="175" class="interactive-slider">
                </div>
                
                <button type="submit" class="btn-primary calculate-btn">Analyze Metrics</button>
            </form>
            
            <!-- Results & AI -->
            <div id="result-box" class="simple-result hidden">
                <div class="bmi-score-wrapper">
                    <h3>Your BMI Score</h3>
                    <div class="score-badge" id="bmi-score">--</div>
                </div>

                <!-- Visual BMI Scale -->
                <div class="bmi-scale-container">
                    <div class="bmi-scale">
                        <div class="scale-segment under" title="Underweight (< 18.5)"></div>
                        <div class="scale-segment normal" title="Normal (18.5 - 24.9)"></div>
                        <div class="scale-segment over" title="Overweight (25 - 29.9)"></div>
                        <div class="scale-segment obese" title="Obese (30+)"></div>
                        <div class="scale-indicator" id="scale-indicator"></div>
                    </div>
                    <div class="scale-labels">
                        <span>Under</span>
                        <span>Normal</span>
                        <span>Over</span>
                        <span>Obese</span>
                    </div>
                </div>

                <div class="ai-suggestion-box">
                    <strong>AI Insight</strong>
                    <p id="ai-suggestion-text"></p>
                </div>
            </div>
        </div>
    </main>
    <script src="assets/js/script.js"></script>
</body>
</html>