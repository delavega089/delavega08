<?php
include "../config/auth.php"; // ✅ correct path
include "../config/db.php";
requireLogin();

?>
<?php include "../includes/user_header.php"; ?>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>👋 Welcome Back</h3>
        <span class="text-muted">User Dashboard</span>
    </div>

    <!-- STATS CARDS -->
    <div class="row g-3">

        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3 text-center">
                <h5>Total Orders</h5>
                <h3 class="text-primary">12</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3 text-center">
                <h5>Pending</h5>
                <h3 class="text-warning">3</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3 text-center">
                <h5>Completed</h5>
                <h3 class="text-success">8</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 p-3 text-center">
                <h5>Cancelled</h5>
                <h3 class="text-danger">1</h3>
            </div>
        </div>

    </div>

    <!-- QUICK ACTIONS -->
    <div class="row mt-4 g-3">

        <div class="col-md-6">
            <div class="card shadow-sm p-4">
                <h5>🛒 Start Shopping</h5>
                <p>Browse latest products and deals.</p>
                <a href="/ecommerce/user/products.php" class="btn btn-primary">
                    View Products
                </a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm p-4">
                <h5>🧾 My Orders</h5>
                <p>Track your order history.</p>
                <a href="/ecommerce/user/my_orders.php" class="btn btn-dark">
                    View Orders
                </a>
            </div>
        </div>

    </div>

    <!-- RECENT ORDERS (optional section) -->
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">📦 Recent Orders</h5>
        </div>
        <div class="card-body">

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>#101</td>
                        <td>₱1,500</td>
                        <td><span class="badge bg-warning">Pending</span></td>
                        <td>2026-05-07</td>
                    </tr>
                </tbody>
            </table>

        </div>
    </div>

</div>

<?php include "../includes/user_footer.php"; ?>


