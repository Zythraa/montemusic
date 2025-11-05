<?php
include "../config.php";

$data = json_decode(file_get_contents("php://input"), true);
if(empty($data['id'])) { http_response_code(400); echo json_encode(["message"=>"Song ID required"]); exit; }

$id = (int)$data['id'];
$fields = [];
$params = [];

// Optional fields
$columns = ['title','artist','album','genre','release_year','duration_sec','cover_url','user_id'];
foreach($columns as $col){
    if(isset($data[$col])){
        $fields[] = "$col=?";
        $params[] = $data[$col];
    }
}

if(empty($fields)){ http_response_code(400); echo json_encode(["message"=>"No fields to update"]); exit; }

$params[] = $id;
$sql = "UPDATE songs SET " . implode(", ", $fields) . " WHERE id=?";
$stmt = $conn->prepare($sql);

if($stmt->execute($params)) echo json_encode(["message"=>"Song updated"]);
else { http_response_code(500); echo json_encode(["message"=>"Update failed"]); }
?>
