<?php
include "../../config/db.php";
include "../../config/auth.php";

requireLogin();
requireAdmin();

$result = $conn->query("
    SELECT orders.*, users.name 
    FROM orders 
    LEFT JOIN users ON users.id = orders.user_id
    ORDER BY orders.id DESC
");

$data = [];

while($row = $result->fetch_assoc()) {

    $status = strtolower($row['status']);

    $isLocked = in_array($status, ['delivered', 'cancelled']);

    $color = match($status) {
        'pending' => 'warning',
        'processing' => 'info',
        'shipped' => 'primary',
        'delivered' => 'success',
        'cancelled' => 'danger',
        default => 'secondary'
    };

    $data[] = [
    "id" => "#" . $row['id'],
    "customer" => $row['name'] ?? 'N/A',
    "total" => "₱" . number_format($row['total'], 2),
    "date" => $row['created_at'],
    "status" => "
    <span class='badge bg-$color mb-1 d-block'>".ucfirst($status)."</span>
    <select class='form-select form-select-sm status-change'data-id='{$row['id']}'" . ($isLocked ? 'disabled' : '') . ">
        <option value='pending' ".($status=='pending'?'selected':'').">Pending</option>
        <option value='processing' ".($status=='processing'?'selected':'').">Processing</option>
        <option value='shipped' ".($status=='shipped'?'selected':'').">Shipped</option>
        <option value='delivered' ".($status=='delivered'?'selected':'').">Delivered</option>
        <option value='cancelled' " . ($status=='cancelled'?'selected':'') . ">Cancelled</option>
    </select>
",
    "action" => "
    <div class='btn-group'>

        <button class='btn btn-primary btn-sm viewOrderBtn' data-id='{$row['id']}'>
            <i class='bi bi-eye'></i> View
        </button>

        " . (!in_array($status, ['delivered', 'cancelled']) ? "
            <button class='btn btn-danger btn-sm cancel-order' data-id='{$row['id']}'>
                <i class='bi bi-x-circle'></i> Cancel
            </button>
        " : "") . "

    </div>
"
];
}

echo json_encode(["data" => $data]);

?>
