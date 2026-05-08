<?php
session_start();
include "../config/db.php";

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    header("Location: login.php");
    exit();
}

/* ======================
   GET CHECKOUT DATA
====================== */
$fullname = $_POST['fullname'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';
$city = $_POST['city'] ?? '';
$zipcode = $_POST['zipcode'] ?? '';
$payment_method = $_POST['payment_method'] ?? 'COD';

/* ======================
   GET CART
====================== */
$sql = "SELECT c.product_id, c.quantity, p.price, p.stock
        FROM cart c
        JOIN products p ON p.id = c.product_id
        WHERE c.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cart = [];
$total = 0;

while ($row = $result->fetch_assoc()) {
    $cart[] = $row;
    $total += $row['price'] * $row['quantity'];
}

if (empty($cart)) {
    header("Location: cart.php");
    exit();
}

/* ======================
   STOCK VALIDATION
====================== */
foreach ($cart as $item) {
    if ($item['stock'] < $item['quantity']) {
        die("Not enough stock for product ID: " . $item['product_id']);
    }
}

/* ======================
   TRANSACTION START
====================== */
$conn->begin_transaction();

try {

    // 1. INSERT ORDER (UPDATED)
    $stmt = $conn->prepare("
        INSERT INTO orders (
            user_id, total,
            fullname, phone, address, city, zipcode,
            payment_method, status
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')
    ");

    $stmt->bind_param(
        "idssssss",
        $user_id,
        $total,
        $fullname,
        $phone,
        $address,
        $city,
        $zipcode,
        $payment_method
    );

    $stmt->execute();

    $order_id = $conn->insert_id;

    // 2. INSERT ORDER ITEMS
    $stmtItem = $conn->prepare("
        INSERT INTO order_items (order_id, product_id, price, quantity)
        VALUES (?, ?, ?, ?)
    ");

    // 3. UPDATE STOCK
    $stmtStock = $conn->prepare("
        UPDATE products 
        SET stock = stock - ? 
        WHERE id = ?
    ");

    foreach ($cart as $item) {

        $product_id = $item['product_id'];
        $price      = $item['price'];
        $quantity   = $item['quantity'];

        $stmtItem->bind_param("iidi", $order_id, $product_id, $price, $quantity);
        $stmtItem->execute();

        $stmtStock->bind_param("ii", $quantity, $product_id);
        $stmtStock->execute();
    }

    // 4. CLEAR CART
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $conn->commit();

    $_SESSION['order_success'] = true;
    $_SESSION['order_id'] = $order_id;

    header("Location: success.php");
    exit();

} catch (Exception $e) {

    $conn->rollback();
    echo "Order Failed: " . $e->getMessage();
}
?>