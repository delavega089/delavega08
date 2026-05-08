<?php
include "../config/db.php";
include "../auth/auth_check.php";

// optional: block non-logged users (if not already handled in auth_check)
if(!isset($_SESSION['user_id'])){
    header("Location: /ecommerce/auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'] ?? null;

$cart = [];
$total = 0;

if ($user_id) {

    $sql = "SELECT c.product_id, c.quantity,
               p.name, p.price
        FROM cart c
        JOIN products p ON p.id = c.product_id
        WHERE c.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

while($row = $result->fetch_assoc()){
    $cart[] = $row;
}
}
?>

<?php include "../includes/user_header.php"; ?>

<div class="container mt-4">

    <h2 class="mb-4">🧺 Your Cart</h2>

<?php if(empty($cart)): ?>
    <div class="alert alert-warning">Your cart is empty</div>
<?php else: ?>

   <table class="table table-bordered" id="cart-table">

        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th>Action</th>
        </tr>

        <?php $total = 0; ?>

<?php foreach($cart as $item): ?>

<?php
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
?>

<tr id="row-<?= $item['product_id'] ?>">

    <td><?= htmlspecialchars($item['name']) ?></td>

    <td>₱<?= number_format($item['price'], 2) ?></td>

    <td>
        <button class="btn btn-sm btn-secondary minusQty" data-id="<?= $item['product_id'] ?>">-</button>

        <span class="mx-2" id="qty-<?= $item['product_id'] ?>">
            <?= $item['quantity'] ?>
        </span>

        <button class="btn btn-sm btn-secondary plusQty" data-id="<?= $item['product_id'] ?>">+</button>
    </td>

    <td id="subtotal-<?= $item['product_id'] ?>">
        ₱<?= number_format($subtotal, 2) ?>
    </td>

    <td>
        <button class="btn btn-danger btn-sm removeItem" data-id="<?= $item['product_id'] ?>">
            Remove
        </button>
    </td>

</tr>

<?php endforeach; ?>

    </table>

    <div class="text-end mt-3">

    <h4 class="mb-3">Total: ₱<?= number_format($total, 2) ?></h4>

    <a href="checkout.php" class="btn btn-primary">
        Review Order
    </a>

</div>

<?php endif; ?>

</div>
<?php include "../includes/user_footer.php"; ?>