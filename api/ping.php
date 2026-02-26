<?php
include_once 'config.php';
header('Content-Type: application/json');
echo json_encode(["status" => "success", "message" => "Koneksi ke backend BERHASIL!"]);
?>
