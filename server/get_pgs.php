<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include 'db.php'; 

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

try {
    if ($search) {
        // Join owner_listings with us table to get owner details
        $stmt = $pdo->prepare("SELECT o.*, u.name AS owner_name, u.contact AS owner_contact
                               FROM owner_listings o
                               JOIN us u ON o.owner_id = u.id
                               WHERE o.college ILIKE :search
                               ORDER BY o.id DESC");
        $stmt->execute(['search' => "%$search%"]);
    } else {
        $stmt = $pdo->query("SELECT o.*, u.name AS owner_name, u.contact AS owner_contact
                             FROM owner_listings o
                             JOIN us u ON o.owner_id = u.id
                             ORDER BY o.id DESC");
    }

    $accommodations = $stmt->fetchAll();
    echo json_encode(["status" => "success", "accommodations" => $accommodations]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}
?>
