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

// Validate all expected fields
$requiredFields = ['pg_title', 'address', 'rent', 'facilities', 'owner_name', 'owner_contact','tenant_name','tenant_contact', 'move_date', 'accommodation_type'];
foreach ($requiredFields as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        echo json_encode(["status" => "error", "message" => "Missing required field: $field"]);
        exit;
    }
}

// Sanitize inputs
$pg_title = trim($_POST['pg_title']);
$address = trim($_POST['address']);
$rent = intval($_POST['rent']);
$facilities = trim($_POST['facilities']);
$owner_name = trim($_POST['owner_name']);
$owner_contact = trim($_POST['owner_contact']);
$tenant_name = trim($_POST['tenant_name']);
$tenant_contact = ($_POST['tenant_contact']);
$move_date = $_POST['move_date'];
$accommodation_type = trim($_POST['accommodation_type']);
$notes = trim($_POST['notes'] ?? ''); 

try {
    // Insert into `bookings` table
    $stmt = $pdo->prepare("
        INSERT INTO bookings (user_id, pg_title, address, rent, facilities, owner_name, owner_contact ,tenant_name, tenant_contact, move_date, accommodation_type, notes)
        VALUES (:user_id, :pg_title, :address, :rent, :facilities, :owner_name, :owner_contact,:tenant_name,:tenant_contact, :move_date, :accommodation_type, :notes)
    ");
    $stmt->execute([
        'user_id' => $user_id,
        'pg_title' => $pg_title,
        'address' => $address,
        'rent' => $rent,
        'facilities' => $facilities,
        'owner_name' => $owner_name,
        'owner_contact' => $owner_contact,
        'tenant_name' => $tenant_name,
        'tenant_contact' => $tenant_contact,
        'move_date' => $move_date,
        'accommodation_type' => $accommodation_type,
        'notes' => $notes
    ]);

    echo json_encode(["status" => "success", "message" => "Booking confirmed"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}
?>
