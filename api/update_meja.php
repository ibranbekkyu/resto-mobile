<?php
include_once 'config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"));

if(empty($data->id_meja) || empty($data->no_meja) || empty($data->kapasitas) || empty($data->status)){
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap."]);
    exit;
}

try {
    // Basic check unique no_meja if changed? For simplicity, we skip complex uniqueness check on update for now, or assume frontend handles it gracefully. 
    // Ideally check if no_meja exists and is NOT this id.
    $check = $conn->prepare("SELECT id_meja FROM meja WHERE no_meja = :no_meja AND id_meja != :id");
    $check->bindValue(":no_meja", $data->no_meja);
    $check->bindValue(":id", $data->id_meja);
    $check->execute();

    if($check->rowCount() > 0){
        http_response_code(409);
        echo json_encode(["status" => "error", "message" => "Nomor Meja sudah digunakan."]);
        exit;
    }

    $stmt = $conn->prepare("UPDATE meja SET no_meja = :no_meja, kapasitas = :kapasitas, status = :status WHERE id_meja = :id");
    
    $stmt->bindValue(":id", $data->id_meja);
    $stmt->bindValue(":no_meja", $data->no_meja);
    $stmt->bindValue(":kapasitas", $data->kapasitas);
    $stmt->bindValue(":status", $data->status);
    
    $stmt->execute();
    
    echo json_encode(["status" => "success", "message" => "Meja berhasil diupdate!"]);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
