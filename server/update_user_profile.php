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
$name = trim($_POST['name']);
$contact = trim($_POST['contact']);
$username = trim($_POST['username']);

if (empty($name) || empty($contact) || empty($username)) {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE us SET name = :name, contact = :contact, username = :username WHERE id = :user_id");
    $stmt->execute([
        'name' => $name,
        'contact' => $contact,
        'username' => $username,
        'user_id' => $user_id
    ]);

    echo json_encode(["status" => "success", "message" => "Profile updated successfully"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}
?>
