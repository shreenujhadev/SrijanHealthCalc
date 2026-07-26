<?php
// config/db.php
$host = 'localhost';
$db   = 'srijan_health';
$user = 'root';
$pass = ''; // XAMPP default password is empty

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>