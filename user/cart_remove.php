<?php
session_start();
include "../config/db.php";

header('Content-Type: application/json');

$user_id = $_SESSION['user_id'] ?? null;

if(!$user_id){
    echo json_encode(["status"=>"error"]);
    exit;
}

if(isset($_POST['id'])){

    $id = (int) $_POST['id'];

    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $id);
    $stmt->execute();

    echo json_encode(["status"=>"success"]);
}