<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

     <!--
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
-->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!--  SWEETALERT   -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!--  END SWEETALERT   
    <script src="/ecommerce/assets/js/admin-orders.js"></script>
    -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<style>
body {
    overflow-x: hidden;
}

/* ===================== SIDEBAR ===================== */
.sidebar {
    height: 100vh;
    width: 250px;
    position: fixed;
    top: 0;
    left: -250px;
    background: #343a40;
    color: #fff;
    padding-top: 20px;
    transition: 0.3s;
}

/* Sidebar open state */
.sidebar.active {
    left: 0;
}

/* Sidebar links */
.sidebar a,
.sidebar .nav-link {
    display: block;
    padding: 10px 15px;
    color: #fff;
    text-decoration: none;
}

.sidebar a:hover,
.sidebar .nav-link:hover {
    background: #495057;
}

/* Active menu item */
.sidebar .nav-link.active {
    background: #0d6efd;
    border-radius: 5px;
}

/* ===================== CONTENT ===================== */
.content {
    margin-left: 0;
    padding: 20px;
    transition: 0.3s;
}

/* Shift when sidebar opens */
.content.shift {
    margin-left: 250px;
}

/* ===================== RESPONSIVE ===================== */
@media (min-width: 768px) {
    .sidebar {
        left: 0;
    }

    .content {
        margin-left: 250px;
    }
}

#toggleBtn {
    display: none;
}

@media (max-width: 767px) {
    #toggleBtn {
        display: inline-block;
    }
}

/* ===================== TABLE HOVER ===================== */
#productsTable tbody tr:hover {
    background-color: #f8f9fa;
}


</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <hr>
    <a href="dashboard.php" class="nav-link">Dashboard</a>
    <a href="products.php" class="nav-link">Products</a>
    <a href="orders.php" class="nav-link">Orders</a>
    <a href="delivered.php" class="nav-link">Delivered</a>
    <a href="cancelled_order.php" class="nav-link">Cancelled</a>
    <hr>
    <a href="../auth/logout.php" class="nav-link text-danger">Logout</a>

</div>
<!-- TOPBAR -->
<nav class="navbar navbar-dark bg-dark px-3">

    <!-- Sidebar Toggle (Mobile) -->
    <button class="btn btn-light d-md-none" id="toggleBtn">
        ☰
    </button>
    <!-- Title -->
    <span class="navbar-brand mb-0 h1 ms-3">
        Admin Panel
    </span>
    <!-- RIGHT SIDE -->
    <div class="ms-auto dropdown">
        <!-- Username Button -->
        <button class="btn btn-dark dropdown-toggle" data-bs-toggle="dropdown">
            <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?>
        </button>
        <!-- Dropdown Menu -->
        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <a class="dropdown-item text-danger" href="../auth/logout.php">
                    <i class="fa fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</nav>
<!-- MAIN CONTENT -->
<div class="content" id="content">