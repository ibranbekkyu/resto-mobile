<?php
include_once 'config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"));

if(empty($data->id_menu)){
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "ID Menu dibutuhkan."]);
    exit;
}

try {
    $stmt = $conn->prepare("DELETE FROM menu WHERE id_menu = :id");
    $stmt->bindValue(":id", $data->id_menu);
    $stmt->execute();
    
    echo json_encode(["status" => "success", "message" => "Menu berhasil dihapus!"]);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
