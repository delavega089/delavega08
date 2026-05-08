<?php
require_once "../config/db.php";
require_once "../config/auth.php";
require_once "../config/functions.php";
requireLogin();
requireAdmin();

$userResult = $conn->query("SELECT COUNT(*) AS total FROM users");
$totalUsers = $userResult->fetch_assoc()['total'];

// Total Products
$productResult = $conn->query("SELECT COUNT(*) AS total FROM products");
$totalProducts = $productResult->fetch_assoc()['total'];

// Total Orders
$orderResult = $conn->query("SELECT COUNT(*) AS total FROM orders");
$totalOrders = $orderResult->fetch_assoc()['total'];

include "../includes/admin_header.php";


?>


    <h2>Welcome Admin 👋</h2>

    <div class="row mt-4">

    <!-- USERS -->
    <div class="col-md-4">
        <div class="card p-3 shadow">
            <h5><i class="fa fa-users"></i> Total Users</h5>
            <h2><?= $totalUsers ?></h2>
        </div>
    </div>

    <!-- PRODUCTS -->
    <div class="col-md-4">
        <div class="card p-3 shadow">
            <h5><i class="fa fa-box"></i> Products</h5>
            <h2><?= $totalProducts ?></h2>
        </div>
    </div>

    <!-- ORDERS -->
    <div class="col-md-4">
        <div class="card p-3 shadow">
            <h5><i class="fa fa-shopping-cart"></i> Orders</h5>
            <h2><?= $totalOrders ?></h2>
        </div>
    </div>

</div>


<?php include "../includes/admin_footer.php"; ?>