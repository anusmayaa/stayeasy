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
$item_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$product_name = trim($_POST['product_name']);
$price = intval($_POST['price']);
$category = trim($_POST['category']);
$contact_details = trim($_POST['contact_details']);
$description = trim($_POST['description']);

if ($item_id === 0 || empty($product_name) || empty($price) || empty($category) || empty($contact_details) || empty($description)) {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE marketplace_items SET product_name = :product_name, price = :price, category = :category, 
                           contact_details = :contact_details, description = :description WHERE id = :id AND user_id = :user_id");
    $stmt->execute([
        'product_name' => $product_name,
        'price' => $price,
        'category' => $category,
        'contact_details' => $contact_details,
        'description' => $description,
        'id' => $item_id,
        'user_id' => $user_id
    ]);

    echo json_encode(["status" => "success", "message" => "Item updated successfully"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}
?>
