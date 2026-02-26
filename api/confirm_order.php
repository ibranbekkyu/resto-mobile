<?php
include_once 'config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"));

if(empty($data->id_pesanan)){
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "ID Pesanan dibutuhkan."]);
    exit;
}

try {
    // Update order status to paid (lunas)
    $stmt = $conn->prepare("UPDATE transaksi SET status = 'lunas' WHERE id_transaksi = :id");
    $stmt->bindValue(":id", $data->id_pesanan);
    $stmt->execute();
    
    echo json_encode(["status" => "success", "message" => "Pesanan berhasil dikonfirmasi!"]);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
