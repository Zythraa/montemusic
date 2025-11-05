<?php
include "../config.php";

// Get JSON input
$data = json_decode(file_get_contents("php://input"), true);

// Validate required fields
$required = ['title','artist','user_id'];
foreach($required as $field){
    if(empty($data[$field])){
        http_response_code(400);
        echo json_encode(["message"=>"Field $field is required"]);
        exit;
    }
}

$title = $data['title'];
$artist = $data['artist'];
$album = $data['album'] ?? '';
$genre = $data['genre'] ?? '';
$release_year = $data['release_year'] ?? null;
$duration_sec = $data['duration_sec'] ?? null;
$cover_url = $data['cover_url'] ?? '';
$user_id = $data['user_id'];

try {
    $stmt = $conn->prepare("INSERT INTO songs (title, artist, album, genre, release_year, duration_sec, cover_url, user_id) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->execute([$title,$artist,$album,$genre,$release_year,$duration_sec,$cover_url,$user_id]);
    http_response_code(201);
    echo json_encode(["message"=>"Song added","id"=>$conn->lastInsertId()]);
} catch(PDOException $e){
    http_response_code(500);
    echo json_encode(["error"=>$e->getMessage()]);
}
?>
