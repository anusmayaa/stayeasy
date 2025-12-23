<?php
include 'db.php';

try {
    echo "Connected to database successfully!<br>";

    $stmt = $pdo->query("SELECT COUNT(*) FROM us");
    $count = $stmt->fetchColumn();

    echo "Number of us in the database: $count";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
