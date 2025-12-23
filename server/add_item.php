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
$product_name = trim($_POST['product_name']);
$price = intval($_POST['price']);
$category = trim($_POST['category']);
$owner_name = trim($_POST['owner_name']);
$contact_details = trim($_POST['contact_details']);
$description = trim($_POST['description']);

if (empty($product_name) || empty($price) || empty($category) || empty($owner_name) || empty($contact_details) || empty($description)) {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO marketplace_items (user_id, product_name, price, category, owner_name, contact_details, description)
                           VALUES (:user_id, :product_name, :price, :category, :owner_name, :contact_details, :description)");
    $stmt->execute([
        'user_id' => $user_id,
        'product_name' => $product_name,
        'price' => $price,
        'category' => $category,
        'owner_name' => $owner_name,
        'contact_details' => $contact_details,
        'description' => $description
    ]);

    echo json_encode(["status" => "success", "message" => "Item added successfully"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}
?>
