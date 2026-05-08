<?php
require_once "../config/db.php";
require_once "../config/auth.php";

requireLogin();
requireAdmin();

$name  = $_POST['name'];
$price = $_POST['price'];
$stock = $_POST['stock'];

$imageName = "";

if (!empty($_FILES['image']['name'])) {
    $imageName = time() . "_" . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/products/" . $imageName);
}

$stmt = $conn->prepare("INSERT INTO products (name, price, stock, image) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sdis", $name, $price, $stock, $imageName);

if ($stmt->execute()) {
    echo "Product added successfully";
} else {
    echo "Error adding product";
}
?>