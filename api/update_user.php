<?php
include_once 'config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"));

if(empty($data->id_user) || empty($data->username) || empty($data->email) || empty($data->role)){
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap."]);
    exit;
}

try {
    // Update query construction
    $query = "UPDATE users SET username = :username, email = :email, role = :role";
    
    // Only update password if provided
    if(!empty($data->password)){
        $query .= ", password = :password";
    }
    
    $query .= " WHERE id_user = :id";
    
    $stmt = $conn->prepare($query);
    
    $stmt->bindValue(":id", $data->id_user);
    $stmt->bindValue(":username", $data->username);
    $stmt->bindValue(":email", $data->email);
    $stmt->bindValue(":role", $data->role);
    
    if(!empty($data->password)){
        $hashed_password = password_hash($data->password, PASSWORD_DEFAULT);
        $stmt->bindValue(":password", $hashed_password);
    }
    
    $stmt->execute();
    
    echo json_encode(["status" => "success", "message" => "User berhasil diupdate!"]);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
