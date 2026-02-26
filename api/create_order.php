<?php
include_once 'config.php';
header('Content-Type: application/json');

// Get JSON input
$data = json_decode(file_get_contents("php://input"));

// Validate input
if(empty($data->user_id) || empty($data->meja_id) || empty($data->items) || empty($data->total_amount)){
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap."]);
    exit;
}

try {
    $conn->beginTransaction();

    // Use provided date or default to NOW()
    $tanggal = !empty($data->tanggal) ? $data->tanggal : date('Y-m-d H:i:s');
    
    // Use provided name or default to "Konsumen"
    $nama_konsumen = !empty($data->nama_konsumen) ? $data->nama_konsumen : "Konsumen";

    $stmt = $conn->prepare("INSERT INTO transaksi (id_user, id_meja, tanggal_transaksi, total_bayar, status, nama_konsumen) VALUES (:uid, :mid, :tanggal, :total, 'belum_bayar', :nama)");
    $stmt->bindValue(":tanggal", $tanggal);
    $stmt->bindValue(":nama", $nama_konsumen);
    $stmt->bindValue(":uid", $data->user_id);
    $stmt->bindValue(":mid", $data->meja_id);
    $stmt->bindValue(":total", $data->total_amount);
    $stmt->execute();
    
    $transaksi_id = $conn->lastInsertId();

    // 2. Insert Details
    // Table 'detail_transaksi' has: id_detail, id_transaksi, id_menu, jumlah, subtotal, catatan
    $stmtDetail = $conn->prepare("INSERT INTO detail_transaksi (id_transaksi, id_menu, jumlah, subtotal, catatan) VALUES (:tid, :mid, :qty, :sub, '')");
    
    foreach($data->items as $item) {
        $subtotal = $item->price * $item->qty;
        
        $stmtDetail->bindValue(":tid", $transaksi_id);
        $stmtDetail->bindValue(":mid", $item->id); 
        $stmtDetail->bindValue(":qty", $item->qty);
        $stmtDetail->bindValue(":sub", $subtotal);
        $stmtDetail->execute();
    }

    $conn->commit();
    echo json_encode(["status" => "success", "message" => "Pesanan berhasil dibuat!", "order_id" => $transaksi_id]);

} catch(PDOException $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Gagal membuat pesanan: " . $e->getMessage()]);
}
?>
