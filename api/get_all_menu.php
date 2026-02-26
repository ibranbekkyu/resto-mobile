<?php
include_once 'config.php';
header('Content-Type: application/json');

try {
    $query = "SELECT m.*, k.nama_kategori 
              FROM menu m 
              LEFT JOIN kategori k ON m.id_kategori = k.id_kategori 
              ORDER BY m.id_menu DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $menus = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["status" => "success", "data" => $menus]);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
