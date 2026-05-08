<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>

Swal.fire({
    icon: 'success',
    title: 'Login Successful',
    text: 'Welcome Back!',
    timer: 2000,
    showConfirmButton: false
}).then(() => {

    <?php

    if($_SESSION['role'] === 'admin'){
        echo "window.location='/ecommerce/admin/dashboard.php';";
    } else {
        echo "window.location='/ecommerce/user/dashboard.php';";
    }

    ?>

});

</script>

</body>
</html>