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

while ($row = $result->fetch_assoc()) {

    $status = strtolower($row['status'] ?? 'pending');

    $color = match($status) {
        'pending' => 'warning',
        'processing' => 'info',
        'shipped' => 'primary',
        'delivered' => 'success',
        'cancelled' => 'danger',
        default => 'secondary'
    };

    $id = (int)($row['id'] ?? 0);

    $total = (float)($row['total'] ?? 0);

    $date = !empty($row['created_at'])
        ? date("M d, Y h:i A", strtotime($row['created_at']))
        : 'N/A';

    $data[] = [
        "id" => "#".$id,

        "customer" => htmlspecialchars($row['name'] ?? 'N/A'),

        "total" => "₱" . number_format($total, 2),

        "date" => $date,

        "status" => "
            <div class='status-wrapper' data-id='{$id}'>

                <span class='badge bg-{$color} mb-1 d-block status-badge'>
                    " . ucfirst($status) . "
                </span>

                <select class='form-select form-select-sm status-change'
                        data-id='{$id}'
                        " . ($status === 'delivered' ? 'disabled' : '') . ">

                    <option value='pending' " . ($status === 'pending' ? 'selected' : '') . ">Pending</option>
                    <option value='processing' " . ($status === 'processing' ? 'selected' : '') . ">Processing</option>
                    <option value='shipped' " . ($status === 'shipped' ? 'selected' : '') . ">Shipped</option>
                    <option value='delivered' " . ($status === 'delivered' ? 'selected' : '') . ">Delivered</option>
                    <option value='cancelled' " . ($status === 'cancelled' ? 'selected' : '') . ">Cancelled</option>

                </select>

            </div>
        ",

        "action" => "
            <button class='btn btn-primary btn-sm viewOrderBtn'
                    data-id='{$id}'>
                View
            </button>
        "
    ];
}

echo json_encode([
    "data" => $data
], JSON_UNESCAPED_UNICODE);

exit;
?>
