<?php

$host = getenv("DB_HOST");
$port = getenv("DB_PORT");
$dbname = getenv("DB_NAME");
$username = getenv("DB_USERNAME");
$password = getenv("DB_PASSWORD");



$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";






try {
  $pdo = new PDO($dsn, $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC 
  ]);

 

  $stmt = $pdo->query("SELECT DATABASE()");
  $dbName = $stmt->fetchColumn();

} catch (PDOException $e) {

    error_log("DATABASE ERROR: " . $e->getMessage());

    echo "<pre>";
    echo htmlspecialchars($e->getMessage());
    echo "</pre>";

    exit;
}


