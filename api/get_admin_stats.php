<?php
include_once 'config.php';
header('Content-Type: application/json');

try {
    // Total Orders (Transactions)
    $stmtOrders = $conn->query("SELECT COUNT(*) FROM transaksi");
    $totalOrders = $stmtOrders->fetchColumn();

    // Total Revenue (Total Bayar of Lunas transactions)
    $stmtRevenue = $conn->query("SELECT SUM(total_bayar) FROM transaksi WHERE status = 'lunas'");
    $totalRevenue = $stmtRevenue->fetchColumn() ?: 0;

    // Total Menu Items
    $stmtMenu = $conn->query("SELECT COUNT(*) FROM menu");
    $totalMenu = $stmtMenu->fetchColumn();

    // Total Active Users
    $stmtUsers = $conn->query("SELECT COUNT(*) FROM users WHERE status = 'active'");
    $totalUsers = $stmtUsers->fetchColumn();

    echo json_encode([
        "status" => "success",
        "data" => [
            "total_orders" => number_format($totalOrders, 0, ',', '.'),
            "total_revenue" => "Rp " . number_format($totalRevenue, 0, ',', '.'),
            "total_menu" => $totalMenu,
            "total_users" => $totalUsers
        ]
    ]);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
