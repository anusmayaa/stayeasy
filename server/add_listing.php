<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include 'db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['userType'] !== "owner") {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

$title = trim($_POST['title']);
$description = trim($_POST['description']);
$rent = intval($_POST['rent']);
$address = trim($_POST['address']);
$college = trim($_POST['college']);
$facilities = trim($_POST['facilities']);
$contact = trim($_POST['contact']);
$owner_id = $_SESSION['user_id'];

if (empty($title) || empty($description) || empty($rent) || empty($college) || empty($address) || empty($facilities) || empty($contact) ) {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO owner_listings (owner_id, title, description, college, rent, address, facilities, contact) 
                           VALUES (:owner_id, :title, :description, :college, :rent, :address, :facilities, :contact)");
    $stmt->execute([
        'owner_id' => $owner_id,
        'title' => $title,
        'description' => $description,
        'college' => $college,
        'rent' => $rent,
        'address' => $address,
        'facilities' => $facilities,
        'contact' => $contact
    ]);

    echo json_encode(["status" => "success", "message" => "Listing added successfully"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}
?>
