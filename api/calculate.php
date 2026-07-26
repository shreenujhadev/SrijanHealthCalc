<?php
// api/calculate.php
session_start();
require '../config/db.php';
$env = require '../config/env.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized."]);
    exit;
}

$weight = (float)($_POST['weight'] ?? 0);
$height = (float)($_POST['height'] ?? 0);

if ($weight <= 0 || $height <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid metrics."]);
    exit;
}

// Calculate BMI
$height_m = $height / 100;
$bmi = round($weight / ($height_m * $height_m), 1);

// Call AI API
$prompt = "I am a user whose BMI is $bmi. Provide a very brief, 3-sentence maximum, professional health suggestion based on this BMI. Do not use markdown.";
$url = $env['AI_API_URL'] . $env['AI_API_KEY'];
$data = json_encode(["contents" => [["parts" => [["text" => $prompt]]]]]);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Crucial for XAMPP local environment
$response = curl_exec($ch);
$curl_error = curl_error($ch);
curl_close($ch);

$ai_suggestion = "AI suggestion unavailable.";
if ($curl_error) {
    $ai_suggestion = "Connection Error: " . $curl_error;
} elseif ($response) {
    $resultData = json_decode($response, true);
    if (isset($resultData['candidates'][0]['content']['parts'][0]['text'])) {
        $ai_suggestion = trim($resultData['candidates'][0]['content']['parts'][0]['text']);
    } elseif (isset($resultData['error']['message'])) {
        $ai_suggestion = "API Error: " . $resultData['error']['message'];
    }
}

// Save record to DB
$stmt = $conn->prepare("INSERT INTO bmi_records (user_id, height_cm, weight_kg, bmi_score, ai_suggestion) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iddds", $_SESSION['user_id'], $height, $weight, $bmi, $ai_suggestion);
$stmt->execute();
$stmt->close();
$conn->close();

// Return JSON to frontend
echo json_encode(["status" => "success", "bmi" => $bmi, "suggestion" => $ai_suggestion]);
?>