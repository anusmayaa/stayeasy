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
$title = trim($_POST['title']);
$address = trim($_POST['address']);
$rent = intval($_POST['rent']);
$college = trim($_POST['college']);
$facilities = trim($_POST['facilities']);
$contact = trim($_POST['contact']);

if ( empty($title) || empty($address) || empty($rent) || empty($college) || empty($facilities) || empty($contact)) {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE owner_listings SET title = :title, address = :address, rent = :rent, college = :college, 
                           facilities = :facilities, contact = :contact WHERE owner_id = :user_id");
    
    $stmt->execute([
        'title' => $title,
        'address' => $address,
        'rent' => $rent,
        'college' => $college,
        'facilities' => $facilities,
        'contact' => $contact,
        'user_id' => $user_id
    ]);

    echo json_encode(["status" => "success", "message" => "Property updated successfully"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}
?>
