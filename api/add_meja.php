<?php
include_once 'config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"));

if(empty($data->no_meja) || empty($data->kapasitas) || empty($data->status)){
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap."]);
    exit;
}

try {
    // Check if no_meja exists
    $check = $conn->prepare("SELECT id_meja FROM meja WHERE no_meja = :no_meja");
    $check->bindValue(":no_meja", $data->no_meja);
    $check->execute();
    
    if($check->rowCount() > 0){
        http_response_code(409);
        echo json_encode(["status" => "error", "message" => "Nomor Meja sudah ada."]);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO meja (no_meja, kapasitas, status) VALUES (:no_meja, :kapasitas, :status)");
    
    $stmt->bindValue(":no_meja", $data->no_meja);
    $stmt->bindValue(":kapasitas", $data->kapasitas);
    $stmt->bindValue(":status", $data->status);
    
    $stmt->execute();
    
    echo json_encode(["status" => "success", "message" => "Meja berhasil ditambahkan!"]);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
