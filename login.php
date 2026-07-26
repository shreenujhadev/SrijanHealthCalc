<?php
// login.php
session_start();
require 'config/db.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (isset($_POST['login'])) {
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $username;
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "User not found.";
        }
        $stmt->close();
    } elseif (isset($_POST['register'])) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hashed_password);
        
        if ($stmt->execute()) {
            $success = "Registration successful! You can now log in.";
        } else {
            $error = "Username already exists.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SrijanHealthCalc</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="nav-brand">SrijanHealthCalc</a>
        <button class="theme-toggle-btn">🌙 Dark Mode</button>
    </nav>

    <main class="main-content">
        <div style="background: var(--nav-bg); padding: 30px; border-radius: var(--border-radius); box-shadow: var(--shadow);">
            <h2 style="margin-top: 0;">Welcome Back</h2>
            <p style="color: var(--text-muted); margin-bottom: 20px;">Please login or register to continue.</p>
            
            <?php if($error): ?><p style="color: #ef4444; font-weight: bold;"><?php echo $error; ?></p><?php endif; ?>
            <?php if($success): ?><p style="color: #22c55e; font-weight: bold;"><?php echo $success; ?></p><?php endif; ?>

            <form method="POST" action="login.php">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <div style="display: flex; gap: 15px; margin-top: 10px;">
                    <button type="submit" name="login" style="flex: 1;">Login</button>
                    <button type="submit" name="register" class="btn-secondary" style="flex: 1;">Register</button>
                </div>
            </form>
        </div>
    </main>
    <script src="assets/js/script.js"></script>
</body>
</html>