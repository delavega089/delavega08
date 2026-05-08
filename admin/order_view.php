<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_once "../config/functions.php";

requireLogin();
requireAdmin();

$id = $_GET['id'];

// Get order info
$order = $conn->query("
    SELECT orders.*, users.name 
    FROM orders 
    LEFT JOIN users ON orders.user_id = users.id
    WHERE orders.id = $id
")->fetch_assoc();

// Get items
$items = $conn->query("SELECT * FROM order_items WHERE order_id = $id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2>Order #<?= $order['id'] ?></h2>

    <p><strong>Customer:</strong> <?= $order['name'] ?></p>
    <p><strong>Total:</strong> ₱<?= number_format($order['total'], 2) ?></p>
    <p><strong>Date:</strong> <?= $order['created_at'] ?></p>

    <hr>

    <h4>Items</h4>

    <table class="table table-bordered">

        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>

        <?php while($item = $items->fetch_assoc()): ?>
        <tr>
            <td><?= $item['product_name'] ?></td>
            <td>₱<?= number_format($item['price'], 2) ?></td>
            <td><?= $item['qty'] ?></td>
            <td>₱<?= number_format($item['price'] * $item['qty'], 2) ?></td>
        </tr>
        <?php endwhile; ?>

    </table>

    <a href="orders.php" class="btn btn-secondary">Back</a>

</div>

</body>
</html>