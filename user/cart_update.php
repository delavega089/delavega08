<?php
session_start();
include "../config/db.php";

header('Content-Type: application/json');

$user_id = $_SESSION['user_id'] ?? null;
$id = $_POST['id'] ?? 0;
$action = $_POST['action'] ?? '';

if(!$user_id || !$id){
    echo json_encode(["status"=>"error"]);
    exit;
}

/* =====================
   PLUS
===================== */
if($action === "plus"){

    $stmt = $conn->prepare("SELECT quantity FROM cart WHERE user_id=? AND product_id=?");
    $stmt->bind_param("ii", $user_id, $id);
    $stmt->execute();
    $cart = $stmt->get_result()->fetch_assoc();

    $stmt = $conn->prepare("SELECT stock FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stock = $stmt->get_result()->fetch_assoc()['stock'];

    if($stock <= 0){
        echo json_encode(["status"=>"out_of_stock"]);
        exit;
    }

    if($cart['quantity'] >= $stock){
        echo json_encode(["status"=>"max_stock"]);
        exit;
    }

    $newQty = $cart['quantity'] + 1;

    $stmt = $conn->prepare("UPDATE cart SET quantity=? WHERE user_id=? AND product_id=?");
    $stmt->bind_param("iii", $newQty, $user_id, $id);
    $stmt->execute();

    echo json_encode([
        "status"=>"success",
        "quantity"=>$newQty
    ]);
    exit;
}

/* =====================
   MINUS (THIS IS THE FIX)
===================== */
if($action === "minus"){

    $stmt = $conn->prepare("SELECT quantity FROM cart WHERE user_id=? AND product_id=?");
    $stmt->bind_param("ii", $user_id, $id);
    $stmt->execute();
    $cart = $stmt->get_result()->fetch_assoc();

    if(!$cart){
        echo json_encode(["status"=>"error"]);
        exit;
    }

    $newQty = $cart['quantity'] - 1;

    // REMOVE ITEM IF 0
    if($newQty <= 0){

        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id=? AND product_id=?");
        $stmt->bind_param("ii", $user_id, $id);
        $stmt->execute();

        echo json_encode([
            "status"=>"success",
            "quantity"=>0
        ]);
        exit;
    }

    // UPDATE MINUS
    $stmt = $conn->prepare("UPDATE cart SET quantity=? WHERE user_id=? AND product_id=?");
    $stmt->bind_param("iii", $newQty, $user_id, $id);
    $stmt->execute();

    echo json_encode([
        "status"=>"success",
        "quantity"=>$newQty
    ]);
    exit;
}

echo json_encode(["status"=>"invalid_action"]);

?>