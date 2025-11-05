<?php
include "../config.php";

$data = json_decode(file_get_contents("php://input"), true);

if(empty($data['username']) || empty($data['email']) || empty($data['password'])){
  http_response_code(400);
  echo json_encode(["message"=>"Incomplete data"]);
  exit;
}

$username = $data['username'];
$email = $data['email'];
$passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);

try {
  $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
  $stmt->execute([$username, $email, $passwordHash]);
  http_response_code(201);
  echo json_encode(["message"=>"User created","id"=>$conn->lastInsertId()]);
} catch(PDOException $e) {
  http_response_code(500);
  echo json_encode(["error"=>$e->getMessage()]);
}
?>
