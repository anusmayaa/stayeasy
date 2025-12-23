<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $contact = trim($_POST['contact']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirmPassword']);
    $userType = trim($_POST['userType']);

    if (empty($name) || empty($contact) || empty($email) || empty($username) || empty($password) || empty($confirmPassword)) {
        echo json_encode(["status" => "error", "message" => "All fields are required"]);
        exit;
    }

    if ($password !== $confirmPassword) {
        echo json_encode(["status" => "error", "message" => "Passwords do not match"]);
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    try {
        $stmt = $pdo->prepare("INSERT INTO us (name, contact, email, username, password, user_type) VALUES (:name, :contact, :email, :username, :password, :userType)");
        $stmt->execute([
            'name' => $name,
            'contact' => $contact,
            'email' => $email,
            'username' => $username,
            'password' => $hashedPassword,
            'userType' => $userType
        ]);

        echo json_encode(["status" => "success", "message" => "Signup successful"]);
    } catch (PDOException $e) {
        error_log("Signup Error: " . $e->getMessage());
        echo json_encode(["status" => "error", "message" => "Database error"]);
    }
}
?>
