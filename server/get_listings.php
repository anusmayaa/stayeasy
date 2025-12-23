<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['userType'] !== "owner") {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

$user_id = $_SESSION["user_id"]
try {
    $stmt = pdo->prepare("SELECT o.*, u.name AS owner_name, u.contact AS owner_contact
    FROM owner_listings o
    JOIN us u ON o.owner_id = u.id
    WHERE o.id ILIKE :user_id
    ")
    $stmt->execute(['user_id'=>"%$user_id%"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}
?>
