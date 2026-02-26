<?php
include_once 'config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"));

if(empty($data->id_menu) || empty($data->nama_menu) || empty($data->harga) || empty($data->id_kategori)){
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap."]);
    exit;
}

try {
    $stmt = $conn->prepare("UPDATE menu SET nama_menu = :nama, harga = :harga, id_kategori = :kat, stok = :stok, deskripsi = :desk, status = :status WHERE id_menu = :id");
    
    $stmt->bindValue(":id", $data->id_menu);
    $stmt->bindValue(":nama", $data->nama_menu);
    $stmt->bindValue(":harga", $data->harga);
    $stmt->bindValue(":kat", $data->id_kategori);
    $stmt->bindValue(":stok", $data->stok);
    $stmt->bindValue(":desk", $data->deskripsi);
    $stmt->bindValue(":status", $data->status);
    
    $stmt->execute();
    
    echo json_encode(["status" => "success", "message" => "Menu berhasil diupdate!"]);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
