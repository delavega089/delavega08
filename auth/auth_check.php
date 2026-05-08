<?php

// ✅ Start session only if not started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../config/db.php";

// check login
if(!isset($_SESSION['user_id'])){
    header("Location: /ecommerce/auth/login.php");
    exit();
}
?>