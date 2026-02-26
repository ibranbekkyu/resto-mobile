<?php
include_once 'config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo "Endpoint Register Aktif. Gunakan POST untuk mendaftar.";
    exit;
}

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->username) && !empty($data->email) && !empty($data->password)){
    
    try {
        // Check if username or email already exists
        $check_query = "SELECT id_user FROM users WHERE username = :username OR email = :email LIMIT 1";
        $check_stmt = $conn->prepare($check_query);
        $check_stmt->bindValue(":username", $data->username);
        $check_stmt->bindValue(":email", $data->email);
        $check_stmt->execute();

        if($check_stmt->rowCount() > 0){
            http_response_code(400);
            echo json_encode(array("status" => "error", "message" => "Username atau Email sudah terdaftar."));
            exit;
        }

        // Role is fixed to 'konsumen' for this endpoint
        $role = 'konsumen';
        $status = 'active';

        $query = "INSERT INTO users (username, password, email, role, status) 
                  VALUES (:username, :password, :email, :role, :status)";
        
        $stmt = $conn->prepare($query);
        
        $stmt->bindValue(":username", $data->username);
        $stmt->bindValue(":password", $data->password);
        $stmt->bindValue(":email", $data->email);
        $stmt->bindValue(":role", $role);
        $stmt->bindValue(":status", $status);
        
        if($stmt->execute()){
            http_response_code(201);
            echo json_encode(array("status" => "success", "message" => "Registrasi berhasil! Akun Anda sudah terdaftar di database."));
        } else {
            $err = $stmt->errorInfo();
            http_response_code(500);
            echo json_encode(array("status" => "error", "message" => "SQL Error: " . $err[2]));
        }
    } catch(PDOException $e) {
        http_response_code(500);
        echo json_encode(array("status" => "error", "message" => "Database Error: " . $e->getMessage()));
    }
} else {
    http_response_code(400);
    echo json_encode(array("status" => "error", "message" => "Data tidak lengkap. Harap isi Username, Email, dan Password."));
}
?>
