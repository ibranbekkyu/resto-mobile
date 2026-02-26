<?php
include_once 'config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"));

if(empty($data->username) || empty($data->email) || empty($data->password) || empty($data->role)){
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap."]);
    exit;
}

try {
    // Check if email or username exists
    $check = $conn->prepare("SELECT id_user FROM users WHERE email = :email OR username = :username");
    $check->bindValue(":email", $data->email);
    $check->bindValue(":username", $data->username);
    $check->execute();
    
    if($check->rowCount() > 0){
        http_response_code(409);
        echo json_encode(["status" => "error", "message" => "Username atau Email sudah terdaftar."]);
        exit;
    }

    $hashed_password = password_hash($data->password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, :role)");
    
    $stmt->bindValue(":username", $data->username);
    $stmt->bindValue(":email", $data->email);
    $stmt->bindValue(":password", $hashed_password);
    $stmt->bindValue(":role", $data->role);
    
    $stmt->execute();
    
    echo json_encode(["status" => "success", "message" => "User berhasil ditambahkan!"]);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
