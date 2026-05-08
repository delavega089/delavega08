<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>

Swal.fire({
    icon: 'error',
    title: 'Login Failed',
    text: 'Invalid Email or Password'
}).then(() => {
    window.location='/ecommerce/auth/login.php';
});

</script>

</body>
</html>