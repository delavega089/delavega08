<?php
include "../config/db.php";
include "../config/auth.php";

requireLogin();
requireAdmin();

$result = $conn->query("
    SELECT orders.*, users.name 
    FROM orders 
    LEFT JOIN users ON orders.user_id = users.id
    ORDER BY orders.id DESC
");

$data = [];

while($row = $result->fetch_assoc()) {

    $status = $row['status'];

    $color = match($status) {
        'pending' => 'warning',
        'processing' => 'info',
        'shipped' => 'primary',
        'delivered' => 'success',
        default => 'secondary'
    };

    $data[] = [
        "id" => "#" . $row['id'],
        "customer" => $row['name'],
        "total" => "₱" . number_format($row['total'], 2),
        "date" => $row['created_at'],
        "status" => "<span class='badge bg-$color'>".ucfirst($status)."</span>",
        "action" => "<button class='btn btn-primary btn-sm viewOrderBtn' data-id='{$row['id']}'>View</button>"
    ];
}

echo json_encode(["data" => $data]);

?>