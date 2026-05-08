<?php
session_start();
include "../config/db.php";

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    header("Location: login.php");
    exit();
}

// Get cart
$sql = "SELECT c.product_id, c.quantity, p.name, p.price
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
?>

<?php include "../includes/user_header.php"; ?>

<div class="container mt-5">

    <h3 class="mb-4">🧾 Checkout</h3>

    <div class="row">

        <!-- LEFT: FORM -->
        <div class="col-md-7">

            <form action="place_order.php" method="POST">

                <!-- ADDRESS -->
                <div class="card p-3 mb-3">
                    <h5>📍 Shipping Address</h5>

                    <input type="text" name="fullname" class="form-control mb-2" placeholder="Full Name" required>

                    <input type="text" name="phone" class="form-control mb-2" placeholder="Phone Number" required>

                    <input type="text" name="address" class="form-control mb-2" placeholder="Complete Address" required>

                    <div class="row">
                        <div class="col">
                            <input type="text" name="city" class="form-control" placeholder="City" required>
                        </div>
                        <div class="col">
                            <input type="text" name="zipcode" class="form-control" placeholder="ZIP Code">
                        </div>
                    </div>
                </div>

                <!-- PAYMENT -->
                <div class="card p-3 mb-3">
                    <h5>💳 Payment Method</h5>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" value="COD" checked>
                        <label class="form-check-label">Cash on Delivery</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" value="GCASH">
                        <label class="form-check-label">GCash</label>
                    </div>

                </div>

        </div>

        <!-- RIGHT: SUMMARY -->
        <div class="col-md-5">

            <div class="card p-3 shadow">

                <h5>Order Summary</h5>

                <hr>

                <?php foreach ($cart as $item): ?>
                    <div class="d-flex justify-content-between">
                        <span><?= $item['name'] ?> x <?= $item['quantity'] ?></span>
                        <span>₱<?= $item['price'] * $item['quantity'] ?></span>
                    </div>
                <?php endforeach; ?>

                <hr>

                <h5>Total: ₱<?= $total ?></h5>

                <hr>

                <button class="btn btn-success w-100">
                    Place Order
                </button>

            </div>

        </div>

        </form>

    </div>

</div>

<?php include "../includes/user_footer.php"; ?>