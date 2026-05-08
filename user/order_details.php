<?php
include "../config/db.php";
header('Content-Type: application/json');

$id = $_GET['id'] ?? 0;

$sql = "
    SELECT 
        p.name AS product_name,
        oi.quantity AS qty,
        oi.price
    FROM order_items oi
    JOIN products p ON p.id = oi.product_id
    WHERE oi.order_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

$items = [];

while ($row = $result->fetch_assoc()) {
    $items[] = $row;
}

echo json_encode(["items" => $items]);

?>