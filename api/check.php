<?php
include_once 'config.php';

echo "<h3>Diagnostic Database</h3>";
if(isset($conn)) {
    echo "<p style='color: green;'>✅ Koneksi ke MySQL Berhasil!</p>";
    
    $query = "SELECT COUNT(*) as total FROM users";
    try {
        $stmt = $conn->query($query);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<p>Total User di Database: <strong>" . $row['total'] . "</strong></p>";
        
        echo "<h4>Daftar User:</h4>";
        $query = "SELECT username, email, role FROM users";
        $stmt = $conn->query($query);
        echo "<ul>";
        while($user = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<li>" . $user['username'] . " (" . $user['role'] . ") - " . $user['email'] . "</li>";
        }
        echo "</ul>";
    } catch(Exception $e) {
        echo "<p style='color: red;'>❌ Gagal membaca tabel users: " . $e->getMessage() . "</p>";
        echo "<p>Pastikan Anda sudah melakukan <strong>IMPORT</strong> file database/db_restoran.sql di phpMyAdmin.</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Koneksi ke MySQL Gagal!</p>";
    echo "<p>Pastikan MySQL di XAMPP sudah menyala.</p>";
}
?>
