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

// Get owner's name
$stmt = $pdo->prepare("SELECT name FROM us WHERE id = :user_id");
$stmt->execute(['user_id' => $user_id]);
$owner = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$owner) {
    echo json_encode(["status" => "error", "message" => "Owner not found"]);
    exit;
}

$owner_name = $owner['name'];

// Fetch bookings for this owner
$stmt = $pdo->prepare("
    SELECT 
        b.*, 
        'Booked' AS booking_status
    FROM bookings b
    WHERE b.owner_name = :owner_name
    ORDER BY b.created_at DESC
");

$stmt->execute(['owner_name' => $owner_name]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(["status" => "success", "bookings" => $bookings]);
?>
