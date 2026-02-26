<?php
include_once 'config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->identifier) && !empty($data->password)){
    
    // Search by email, username, or id_user
    $query = "SELECT id_user, email, role, username, password FROM users 
              WHERE (email = :identifier OR username = :identifier OR id_user = :identifier) 
              LIMIT 1";
    
    try {
        $stmt = $conn->prepare($query);
        $stmt->bindValue(":identifier", $data->identifier);
        $stmt->execute();
        
        if($stmt->rowCount() > 0){
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verify password (supports hashed and plain text for transition)
            $isValid = false;
            if (password_verify($data->password, $user['password'])) {
                $isValid = true;
            } else if ($data->password === $user['password']) {
                $isValid = true;
            }

            if ($isValid) {
                http_response_code(200);
                echo json_encode(array(
                    "status" => "success",
                    "user" => array(
                        "id" => $user['id_user'],
                        "email" => $user['email'],
                        "role" => $user['role'],
                        "name" => $user['username']
                    )
                ));
            } else {
                http_response_code(401);
                echo json_encode(array("status" => "error", "message" => "Login gagal: Password salah."));
            }
        } else {
            http_response_code(401);
            echo json_encode(array("status" => "error", "message" => "Login gagal: Akun tidak ditemukan."));
        }
    } catch(PDOException $e) {
        http_response_code(500);
        echo json_encode(array("status" => "error", "message" => "Database error: " . $e->getMessage()));
    }
} else {
    http_response_code(400);
    echo json_encode(array("status" => "error", "message" => "Data tidak lengkap. Harap isi Email/Username dan Password."));
}
?>
