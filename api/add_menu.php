<?php
include_once 'config.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"));

if(empty($data->nama_menu) || empty($data->harga) || empty($data->id_kategori)){
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap."]);
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO menu (nama_menu, harga, id_kategori, stok, deskripsi, status) VALUES (:nama, :harga, :kat, :stok, :desk, :status)");
    
    $stmt->bindValue(":nama", $data->nama_menu);
    $stmt->bindValue(":harga", $data->harga);
    $stmt->bindValue(":kat", $data->id_kategori);
    $stmt->bindValue(":stok", $data->stok ?? 0);
    $stmt->bindValue(":desk", $data->deskripsi ?? '');
    $stmt->bindValue(":status", $data->status ?? 'available');
    
    $stmt->execute();
    
    echo json_encode(["status" => "success", "message" => "Menu berhasil ditambahkan!"]);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
