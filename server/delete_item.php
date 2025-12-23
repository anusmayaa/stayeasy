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

if ($item_id === 0) {
    echo json_encode(["status" => "error", "message" => "Invalid item ID"]);
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM marketplace_items WHERE id = :id AND user_id = :user_id");
    $stmt->execute(['id' => $item_id, 'user_id' => $user_id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(["status" => "success", "message" => "Item deleted successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Item not found or unauthorized"]);
    }
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}
?>
