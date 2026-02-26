<?php
include_once 'config.php';

header("Content-Type: application/json");

$response = [
    "status" => "success",
    "menu" => [],
    "meja" => [],
    "kategori" => []
];

try {
    // Fetch Menu
    $menu_query = "SELECT m.*, k.nama_kategori 
                   FROM menu m 
                   LEFT JOIN kategori k ON m.id_kategori = k.id_kategori 
                   WHERE m.status = 'available'";
    $menu_stmt = $conn->prepare($menu_query);
    $menu_stmt->execute();
    $response["menu"] = $menu_stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch Tables (Available only)
    $meja_query = "SELECT * FROM meja WHERE status = 'available' ORDER BY no_meja ASC";
    $meja_stmt = $conn->prepare($meja_query);
    $meja_stmt->execute();
    $response["meja"] = $meja_stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch Categories
    $kategori_query = "SELECT * FROM kategori ORDER BY id_kategori ASC";
    $kategori_stmt = $conn->prepare($kategori_query);
    $kategori_stmt->execute();
    $response["kategori"] = $kategori_stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($response);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
