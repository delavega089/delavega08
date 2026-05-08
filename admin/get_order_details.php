<?php
include "../config/db.php";

$order_id = $_POST['order_id'] ?? 0;

// Order Info
$order = $conn->query("
    SELECT o.*, u.name 
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    WHERE o.id = $order_id
")->fetch_assoc();

// Order Items
$items = $conn->query("
    SELECT oi.*, p.name 
    FROM order_items oi
    JOIN products p ON p.id = oi.product_id
    WHERE oi.order_id = $order_id
");

?>

<h5>Customer: <?= $order['name'] ?></h5>
<p>Date: <?= $order['created_at'] ?></p>
<p>Status: <?= ucfirst($order['status']) ?></p>

<hr>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>

    <?php 
    $total = 0;
    while($row = $items->fetch_assoc()): 
        $subtotal = $row['price'] * $row['quantity'];
        $total += $subtotal;
    ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td>₱<?= number_format($row['price'],2) ?></td>
            <td><?= $row['quantity'] ?></td>
            <td>₱<?= number_format($subtotal,2) ?></td>
        </tr>
    <?php endwhile; ?>

    </tbody>
</table>

<h5 class="text-end">Total: ₱<?= number_format($total,2) ?></h5>