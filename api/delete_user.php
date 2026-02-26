<?php
include_once 'config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"));

if(empty($data->id_user)){
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "ID User dibutuhkan."]);
    exit;
}

try {
    $stmt = $conn->prepare("DELETE FROM users WHERE id_user = :id");
    $stmt->bindValue(":id", $data->id_user);
    $stmt->execute();
    
    echo json_encode(["status" => "success", "message" => "User berhasil dihapus!"]);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
