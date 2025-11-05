<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include_once '../config.php';

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(["message" => "Missing ID"]);
    exit;
}

$id = $_GET['id'];

try {
    $stmt = $conn->prepare("SELECT id, username, email, created_at FROM users WHERE id = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo json_encode($user);
    } else {
        http_response_code(404);
        echo json_encode(["message" => "User not found"]);
    }
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>
