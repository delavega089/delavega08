<?php
include "../config/db.php";

header('Content-Type: application/json');

$order_id = $_POST['id'] ?? 0;
$reason   = $_POST['reason'] ?? '';

if (!$order_id) {
    echo json_encode(["status" => "error", "message" => "Invalid order ID"]);
    exit;
}

$conn->begin_transaction();

try {

    /* =========================
       1. CHECK ORDER STATUS
    ========================= */
    $stmt = $conn->prepare("SELECT status FROM orders WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();

    if (!$order) {
        throw new Exception("Order not found");
    }

    if ($order['status'] === 'cancelled') {
        throw new Exception("Order already cancelled");
    }

    /* =========================
       2. GET ORDER ITEMS
    ========================= */
    $stmt = $conn->prepare("
        SELECT product_id, quantity
        FROM order_items
        WHERE order_id = ?
    ");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    if (!$items) {
        throw new Exception("No order items found");
    }

    /* =========================
       3. RESTORE STOCK
    ========================= */
    $stmtStock = $conn->prepare("
        UPDATE products 
        SET stock = stock + ? 
        WHERE id = ?
    ");

    foreach ($items as $item) {
        $stmtStock->bind_param("ii", $item['quantity'], $item['product_id']);
        $stmtStock->execute();
    }

    /* =========================
       4. UPDATE ORDER STATUS + REASON
    ========================= */
    $stmt = $conn->prepare("
        UPDATE orders 
        SET status = 'cancelled', cancel_reason = ?
        WHERE id = ?
        AND status IN ('pending','processing','shipped')
    ");

    $stmt->bind_param("si", $reason, $order_id);
    $stmt->execute();

    if ($stmt->affected_rows === 0) {
        throw new Exception("Order could not be updated");
    }

    $conn->commit();

    echo json_encode(["status" => "success"]);

} catch (Exception $e) {

    $conn->rollback();

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}