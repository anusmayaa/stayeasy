<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "User not logged in"]);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("SELECT * FROM owner_listings WHERE owner_id = :user_id ORDER BY id DESC");
    $stmt->execute(['user_id' => $user_id]);
    $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["status" => "success", "properties" => $properties]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}
?>
