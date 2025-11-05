<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include "../config.php";

$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

if(!$username || !$password){
    http_response_code(400);
    echo json_encode(["message"=>"Username and password required"]);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password, $user['password'])){
        // Login success
        echo json_encode([
            "id" => $user['id'],
            "username" => $user['username'],
            "email" => $user['email']
        ]);
    } else {
        http_response_code(401);
        echo json_encode(["message"=>"Invalid username or password"]);
    }
} catch(PDOException $e){
    http_response_code(500);
    echo json_encode(["message"=>"Server error: ".$e->getMessage()]);
}
?>
