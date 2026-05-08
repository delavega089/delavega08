<?php
session_start();
include "../config/db.php";

header('Content-Type: application/json');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$user_id = $_SESSION['user_id'] ?? null;
$product_id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if (!$user_id) {
    echo json_encode(["status"=>"error","message"=>"User not logged in"]);
    exit;
}

if (!$product_id) {
    echo json_encode(["status"=>"error","message"=>"Invalid product"]);
    exit;
}

try {

    // ✅ 1. GET PRODUCT STOCK
    $stmt = $conn->prepare("SELECT stock FROM products WHERE id=?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if(!$product || $product['stock'] <= 0){
        echo json_encode(["status"=>"out_of_stock"]);
        exit;
    }

    // ✅ 2. CHECK CURRENT CART QTY
    $stmt = $conn->prepare("SELECT quantity FROM cart WHERE user_id=? AND product_id=?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {

        // 🚫 prevent exceeding stock
        if($row['quantity'] >= $product['stock']){
            echo json_encode(["status"=>"max_stock"]);
            exit;
        }

        // ✅ UPDATE
        $stmt = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id=? AND product_id=?");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();

    } else {

        // ✅ INSERT
        $stmt = $conn->prepare("
            INSERT INTO cart (user_id, product_id, quantity)
            VALUES (?, ?, 1)
        ");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
    }

    // ✅ 3. GET TOTAL COUNT
    $stmt = $conn->prepare("
        SELECT COALESCE(SUM(quantity), 0) as total 
        FROM cart 
        WHERE user_id=?
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $count = $stmt->get_result()->fetch_assoc()['total'];

    echo json_encode([
        "status"=>"success",
        "cart_count"=>$count
    ]);

} catch (Exception $e) {

    echo json_encode([
        "status"=>"error",
        "message"=>$e->getMessage()
    ]);
}

?>
