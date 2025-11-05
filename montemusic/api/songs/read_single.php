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
    $stmt = $conn->prepare("SELECT * FROM songs WHERE id = :id AND is_deleted = 0");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $song = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($song) {
        echo json_encode($song);
    } else {
        http_response_code(404);
        echo json_encode(["message" => "Song not found"]);
    }
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>
