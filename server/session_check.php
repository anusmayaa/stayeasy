<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "No user logged in"]);
} else {
    echo json_encode(["status" => "success", "username" => $_SESSION['username'],"user_type" => $_SESSION['userType']]);
}
?>
