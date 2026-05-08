<?php
include "../config/db.php";
include "../config/auth.php";

requireLogin();
requireAdmin();

$id = $_POST['id'];
$status = $_POST['status'];

$allowed = ['pending','processing','shipped','delivered'];

if (!in_array($status, $allowed)) {
    echo json_encode(["success" => false, "message" => "Invalid status"]);
    exit();
}

$conn->query("UPDATE orders SET status='$status' WHERE id=$id");

echo json_encode(["success" => true, "message" => "Updated"]);

?>
