<?php
require "../config/db.php";

$id = $_POST['id'];
$name = $_POST['name'];
$price = $_POST['price'];
$stock = $_POST['stock'];

$conn->query("UPDATE products SET 
name='$name',
price='$price',
stock='$stock'
WHERE id=$id");
?>