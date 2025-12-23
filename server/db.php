<?php

$host = "192.168.16.1";
$dbname = "tya26";
$user = "tya26";
$port = "5432";

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$dbname", $user, $port, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
