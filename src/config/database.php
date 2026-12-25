<?php

try {
    $dsn = "mysql:host=mysql;dbname=skillhub_db;charset=utf8mb4";
    $user = "root";
    $password = "saif";

    $pdo = new PDO($dsn, $user, $password);

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

?>