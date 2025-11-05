<?php
include "../config.php";

$data = json_decode(file_get_contents("php://input"), true);
if(empty($data['id'])) { http_response_code(400); echo json_encode(["message"=>"ID required"]); exit; }

$id = (int)$data['id'];
$fields = [];
$params = [];

if(!empty($data['username'])) { $fields[] = "username=?"; $params[] = $data['username']; }
if(!empty($data['email'])) { $fields[] = "email=?"; $params[] = $data['email']; }
if(!empty($data['password'])) { $fields[] = "password=?"; $params[] = password_hash($data['password'], PASSWORD_DEFAULT); }

if(empty($fields)){ http_response_code(400); echo json_encode(["message"=>"No data to update"]); exit; }

$params[] = $id;
$sql = "UPDATE users SET " . implode(", ", $fields) . " WHERE id=?";
$stmt = $conn->prepare($sql);
if($stmt->execute($params)) echo json_encode(["message"=>"User updated"]);
else { http_response_code(500); echo json_encode(["message"=>"Update failed"]); }
?>
