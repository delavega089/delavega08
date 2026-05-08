<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header text-center">
                    <h4>Register</h4>
                </div>
                <div class="card-body">
                    <form action="register_process.php" method="POST">
                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-person-plus"></i> Register
                        </button>
                    </form>
                    <p class="text-center mt-2">
                        Already Registered? <a href="login.php">Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
if(isset($_GET['status'])){

    $status = $_GET['status'];

    if($status == "success"){
        echo "
        <script>
        Swal.fire({
            icon: 'success',
            title: 'Registration Successful'
        }).then(() => {
            window.location='login.php';
        });
        </script>
        ";
    }

    if($status == "exists"){
        echo "
        <script>
        Swal.fire({
            icon: 'error',
            title: 'Email already exists'
        });
        </script>
        ";
    }

    if($status == "error"){
        echo "
        <script>
        Swal.fire({
            icon: 'error',
            title: 'Something went wrong'
        });
        </script>
        ";
    }
}
?>

</body>
</html>