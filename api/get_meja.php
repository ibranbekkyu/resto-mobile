<?php
include_once 'config.php';
header('Content-Type: application/json');

try {
    $stmt = $conn->prepare("SELECT * FROM meja ORDER BY no_meja ASC");
    $stmt->execute();
    $meja = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["status" => "success", "data" => $meja]);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
