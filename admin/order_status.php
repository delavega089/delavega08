<?php
include "../config/db.php";
include "../config/auth.php";

requireLogin();
requireAdmin();

$id = $_GET['id'];
$status = $_GET['status'];

// Allowed values (SECURITY)
$allowed = ['pending','processing','shipped','delivered'];

if (!in_array($status, $allowed)) {
    die("Invalid status");
}

$conn->query("UPDATE orders SET status='$status' WHERE id=$id");

header("Location: orders.php");
exit();