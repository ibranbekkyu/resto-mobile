<?php
$host = "127.0.0.1";
$username = "root";
$password = "";
$db_name = "db_restoran";

try {
    $conn = new PDO("mysql:host=$host", $username, $password);
    $stmt = $conn->query("SHOW DATABASES LIKE '$db_name'");
    if ($stmt->rowCount() > 0) {
        echo "DATABASE_EXISTS\n";
        $conn->exec("USE $db_name");
        $stmt = $conn->query("SHOW TABLES LIKE 'users'");
        if ($stmt->rowCount() > 0) {
            echo "TABLE_USERS_EXISTS";
        } else {
            echo "TABLE_USERS_MISSING";
        }
    } else {
        echo "DATABASE_MISSING";
    }
} catch(PDOException $e) {
    echo "CONNECTION_FAILED: " . $e->getMessage();
}
?>
