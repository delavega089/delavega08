<?php
include "../../config/db.php";
include "../../config/auth.php";

requireLogin();
requireAdmin();

$id = $_POST['id'];
$status = strtolower($_POST['status']);
$reason = $_POST['reason'] ?? null;

// 1. Get current order status
$check = $conn->query("SELECT status FROM orders WHERE id='$id'");
$order = $check->fetch_assoc();

if (!$order) {
    echo json_encode(["status" => "error", "message" => "Order not found"]);
    exit;
}

// 2. Update order status + reason (single update ONLY)
$update = $conn->query("
    UPDATE orders 
    SET status='$status',
        cancel_reason=" . ($reason ? "'$reason'" : "NULL") . "
    WHERE id='$id'
");

if (!$update) {
    echo json_encode(["status" => "error", "message" => "Failed to update"]);
    exit;
}

// 3. RETURN STOCK ONLY IF CANCELLED (and not previously cancelled)
if ($status == 'cancelled' && $order['status'] != 'cancelled') {

    $items = $conn->query("
        SELECT product_id, quantity 
        FROM order_items 
        WHERE order_id='$id'
    ");

    while ($item = $items->fetch_assoc()) {

        $product_id = $item['product_id'];
        $qty = $item['quantity'];

        $conn->query("
            UPDATE products 
            SET stock = stock + $qty 
            WHERE id = '$product_id'
        ");
    }
}

// 4. RESPONSE
echo json_encode([
    "status" => "success",
    "message" => "Order updated successfully"
]);

?>