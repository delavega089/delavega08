<?php
session_start();
include "../config/db.php";

// ✅ 1. Clean input
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// ✅ 2. Basic validation
if (empty($email) || empty($password)) {
    include "error_alert.php";
    exit();
}

// optional: validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    include "error_alert.php";
    exit();
}

// ✅ 3. Prepared statement (SQL Injection SAFE)
$stmt = $conn->prepare(" SELECT id, email, password, role, name  FROM users  WHERE email = ?  LIMIT 1");

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];


        include "success_alert.php";
        exit();
    }
}

// ❌ fallback (always same response to prevent user enumeration)
include "error_alert.php";
exit();
?>