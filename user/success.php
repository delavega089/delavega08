<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Success</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php if(isset($_SESSION['order_success'])): ?>

<script>
Swal.fire({
    icon: 'success',
    title: 'Order Placed Successfully!',
    text: 'Your order #<?= $_SESSION['order_id'] ?> has been confirmed.',
    timer: 2500,
    showConfirmButton: false
}).then(() => {
    window.location.href = "/ecommerce/user/my_orders.php";
});
</script>

<?php 
unset($_SESSION['order_success']);
unset($_SESSION['order_id']);
endif; 
?>

</body>
</html>