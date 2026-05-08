<?php
include "../config/db.php";
include "../auth/auth_check.php";

// optional: block non-logged users (if not already handled in auth_check)
if(!isset($_SESSION['user_id'])){
    header("Location: /ecommerce/auth/login.php");
    exit();
}


// Get all products
$result = $conn->query("SELECT * FROM products ORDER BY id DESC"); 
?>



<!-- NAVBAR -->
<?php include "../includes/user_header.php"; ?>

<!-- PRODUCTS -->
<div class="container mt-4">

    <h2 class="mb-4 text-center">🛒 Our Products</h2>

    <div class="row">

        <?php while($row = $result->fetch_assoc()): ?>

       <div class="col-md-3 mb-4">
    <div class="card shadow-sm">

        <!-- IMAGE -->
        
        <img src="/ecommerce/uploads/products/<?= !empty($row['image']) ? $row['image'] : 'default.png' ?>" 
            class="card-img-top product-img">

        <div class="card-body text-center">

            <!-- PRODUCT NAME (SAFE) -->
            <h5 class="card-title">
                <?= htmlspecialchars($row['name']) ?>
            </h5>

            <!-- PRICE -->
            <p class="text-success fw-bold">
                ₱<?= number_format($row['price'], 2) ?>
            </p>

            <!-- STOCK DISPLAY -->
            <?php if($row['stock'] <= 0): ?>
                <p class="text-danger fw-bold">Out of Stock</p>

            <?php elseif($row['stock'] <= 5): ?>
                <p class="text-warning">Only <?= $row['stock'] ?> left!</p>

            <?php else: ?>
                <p class="text-muted">Stock: <?= $row['stock'] ?></p>
            <?php endif; ?>

            <!-- BUTTON -->
            <?php if($row['stock'] <= 0): ?>
                <button class="btn btn-secondary w-100" disabled>
                    Out of Stock
                </button>
            <?php else: ?>
                <button class="btn btn-primary w-100 addToCart" data-id="<?= $row['id'] ?>">
                    Add to Cart
                </button>
            <?php endif; ?>

        </div>
    </div>
</div>

        <?php endwhile; ?>

    </div>
</div>
<?php include "../includes/user_footer.php"; ?>
