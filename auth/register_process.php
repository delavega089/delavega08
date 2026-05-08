<?php
include "../config/db.php";

if(isset($_POST['register'])){

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check email
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){

        header("Location: register.php?status=exists");
        exit;

    } else {

        $stmt = $conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
        $stmt->bind_param("sss", $name, $email, $password);

        if($stmt->execute()){

            header("Location: register.php?status=success");
            exit;

        } else {

            header("Location: register.php?status=error");
            exit;
        }
    }
}
?>