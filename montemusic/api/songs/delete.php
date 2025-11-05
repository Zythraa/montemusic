<?php
include "../config.php";

$data = json_decode(file_get_contents("php://input"), true);
if(empty($data['id'])) { http_response_code(400); echo json_encode(["message"=>"Song ID required"]); exit; }

$id = (int)$data['id'];
$stmt = $conn->prepare("UPDATE songs SET is_deleted=1 WHERE id=?");

if($stmt->execute([$id])) echo json_encode(["message"=>"Song deleted"]);
else { http_response_code(500); echo json_encode(["message"=>"Delete failed"]); }
?>
