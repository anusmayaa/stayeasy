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
$property_id = intval($_POST['acc_id']);


try {
    $stmt = $pdo->prepare("SELECT title FROM owner_listings WHERE id = :property_id AND owner_id = :user_id");
    $stmt->execute(['property_id' => $property_id, 'user_id' => $user_id]);
    $property = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$property) {
        echo json_encode(["status" => "error", "message" => "Property not found or unauthorized"]);
        exit;
    }

    $property_title = $property['title'];

    $stmt = $pdo->prepare("DELETE FROM bookings WHERE pg_title = :property_title");
    $stmt->execute(['property_title' => $property_title]);

    $stmt = $pdo->prepare("DELETE FROM owner_listings WHERE id = :property_id AND owner_id = :user_id");
    $stmt->execute(['property_id' => $property_id, 'user_id' => $user_id]);


    if ($stmt->rowCount() > 0) {
        echo json_encode(["status" => "success", "message" => "Property deleted successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Property not found or unauthorized"]);
    }
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}
?>
