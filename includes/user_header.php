<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<style>
  .product-img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: 0.3s;
}

.product-img:hover {
    transform: scale(1.05);
}
</style>

</head>
  

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">

    <a class="navbar-brand fw-bold" href="/ecommerce/user/products.php">
      🛒 MyShop
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link active" href="/ecommerce/user/products.php">Products</a>
        </li>

        <li class="nav-item">
          <a class="nav-link position-relative" href="/ecommerce/user/cart.php">
            Cart 🛒

            <!-- FIXED BADGE -->
            <span id="cart-count"
                  class="position-absolute top-0  translate-middle badge rounded-pill bg-danger">
              0
            </span>

          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/ecommerce/user/my_orders.php">My Orders</a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-warning" href="/ecommerce/auth/logout.php">Logout</a>
        </li>

      </ul>

    </div>
  </div>
</nav>

