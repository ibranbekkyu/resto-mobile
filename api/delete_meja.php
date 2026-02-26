<?php
include_once 'config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"));

if(empty($data->id_meja)){
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "ID Meja dibutuhkan."]);
    exit;
}

try {
    $stmt = $conn->prepare("DELETE FROM meja WHERE id_meja = :id");
    $stmt->bindValue(":id", $data->id_meja);
    $stmt->execute();
    
    echo json_encode(["status" => "success", "message" => "Meja berhasil dihapus!"]);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
