<?php
include_once 'config.php';
header('Content-Type: application/json');

try {
    // Get all orders with details
    $query = "
        SELECT 
            t.id_transaksi as id_pesanan,
            t.id_user,
            t.id_meja,
            t.tanggal_transaksi as tanggal,
            t.total_bayar as total_harga,
            t.status,
            u.username,
            m.no_meja,
            m.kapasitas
        FROM transaksi t
        LEFT JOIN users u ON t.id_user = u.id_user
        LEFT JOIN meja m ON t.id_meja = m.id_meja
        WHERE t.status = 'belum_bayar'
        ORDER BY t.tanggal_transaksi DESC, t.id_transaksi DESC
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get order items for each order
    foreach($orders as &$order) {
        $itemQuery = "
            SELECT 
                dt.id_detail_transaksi as id_detail,
                dt.id_menu,
                dt.jumlah as qty,
                mn.harga,
                mn.nama_menu,
                k.nama_kategori
            FROM detail_transaksi dt
            LEFT JOIN menu mn ON dt.id_menu = mn.id_menu
            LEFT JOIN kategori k ON mn.id_kategori = k.id_kategori
            WHERE dt.id_transaksi = :id_transaksi
        ";
        
        $itemStmt = $conn->prepare($itemQuery);
        $itemStmt->bindValue(':id_transaksi', $order['id_pesanan']);
        $itemStmt->execute();
        $order['items'] = $itemStmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    echo json_encode(["status" => "success", "data" => $orders]);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
