<?php
include "../config.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if($id){
  $stmt = $conn->prepare("SELECT id, username, email, role, created_at FROM users WHERE id=?");
  $stmt->execute([$id]);
  echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
  exit;
}

$stmt = $conn->query("SELECT id, username, email, role, created_at FROM users");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
