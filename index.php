<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SrijanHealthCalc - Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar" style="position: absolute; width: 100%; top: 0; box-sizing: border-box; border: none;">
        <a href="index.php" class="nav-brand" style="color: white;">SrijanHealthCalc</a>
        <div class="nav-links">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php"><button class="btn-secondary">Dashboard</button></a>
                <a href="logout.php"><button class="btn-secondary" style="background: transparent; color: white; border: 1px solid white;">Logout</button></a>
            <?php else: ?>
                <a href="login.php"><button>Login / Register</button></a>
            <?php endif; ?>
        </div>
    </nav>

    <main class="hero-section">
        <h1>Your health, beautifully decoded.</h1>
        <p>Calculate your BMI and receive instant, AI-driven lifestyle insights tailored seamlessly to your body.</p>
        <a href="login.php"><button style="font-size: 1.1rem; padding: 15px 30px;">Get Started</button></a>
    </main>

    <script src="assets/js/script.js"></script>
</body>
</html>