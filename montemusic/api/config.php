<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Database configuration
$host = "127.0.0.1"; // MySQL port, adjust if different
$db   = "montemusic";      // Your database name
$user = "root";             // MySQL username
$pass = "";                 // MySQL password
$charset = "utf8mb4";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$db;charset=$charset", // Use $db here, not $db_name
        $user,
        $pass
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "DB Connection failed: " . $e->getMessage()]);
    exit;
}
?>
