<?php
session_start();
include "../config/db.php";

header('Content-Type: application/json');

$user_id = $_SESSION['user_id'] ?? null;

if(!$user_id){
    echo json_encode([
        "status" => "error",
        "message" => "Not logged in",
        "orders" => []
    ]);
    exit;
}

$sql = "SELECT id, total, status, created_at FROM orders WHERE user_id=? ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$data = [];

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "orders" => $data
]);
?>