<?php
require "../config/db.php";

header('Content-Type: application/json; charset=utf-8');
ob_clean(); // remove any hidden output buffer

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    echo json_encode(["error" => "Invalid ID"]);
    exit;
}

$stmt = $conn->prepare("SELECT id, name, price, stock FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();

echo json_encode($row ?? []);
exit;
?>