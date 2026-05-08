<?php
require "../config/db.php";

$id = $_POST['id'];

// move to archive first
$conn->query("
    INSERT INTO products_archive (id, name, price, stock, deleted_at)
    SELECT id, name, price, stock, NOW()
    FROM products
    WHERE id = $id
");

// then delete
$conn->query("DELETE FROM products WHERE id = $id");
?>