<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body class="bg-light">

<div class="container mt-5">

  <div class="col-md-4 mx-auto">

    <div class="card shadow">

      <div class="card-body">

        <h4 class="text-center mb-3">Login</h4>

        <form method="POST" action="login_process.php">
          <input  type="email" name="email" class="form-control mb-3"placeholder="Email" required>
          <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
          <div class="form-check mb-2">
              <input class="form-check-input" type="checkbox" name="remember" id="remember">
              <label class="form-check-label" for="remember">
                  Remember Me
              </label>
          </div>
          <button type="submit" class="btn btn-success w-100">
              <i class="bi bi-box-arrow-in-right"></i> Login
          </button>
        </form>
        <p class="text-center mt-3">
          No account?
          <a href="register.php">Register</a>
        </p>

      </div>

    </div>

  </div>

</div>

<?php if(isset($_GET['error']) && $_GET['error'] == 'invalid'): ?>

<script>
Swal.fire({
    icon: 'error',
    title: 'Login Failed',
    text: 'Invalid Email or Password'
});
</script>

<?php endif; ?>

</body>
</html>