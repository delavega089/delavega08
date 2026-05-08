<?php
require_once "../config/db.php";
require_once "../config/auth.php";

requireLogin();
requireAdmin();

include "../includes/admin_header.php";

$result = $conn->query("
    SELECT 
        orders.*,
        users.name AS customer_name
    FROM orders
    LEFT JOIN users ON users.id = orders.user_id
    WHERE orders.status = 'delivered'
    ORDER BY orders.id DESC
");
?>
    <h2 class="mb-3">Delivered Orders</h2>

   <div class="table-responsive">

    <table id="deliveredTable" class="table table-bordered table-hover align-middle">

        <!-- HEADER -->
        <thead class="table-dark text-center">
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>

        <!-- BODY -->
        <tbody>

<?php if ($result && $result->num_rows > 0): ?>

    <?php while ($row = $result->fetch_assoc()): ?>

        <tr>
            <td><?= (int)$row['id'] ?></td>

            <td>
                <?= htmlspecialchars($row['customer_name'] ?? 'Unknown User') ?>
            </td>

            <td>
                ₱<?= number_format((float)($row['total'] ?? 0), 2) ?>
            </td>

            <td class="text-center">
                <span class="badge bg-success">Delivered</span>
            </td>

            <td>
                <?= htmlspecialchars($row['created_at'] ?? '') ?>
            </td>
        </tr>

    <?php endwhile; ?>

<?php endif; ?>

</tbody>

    </table>

</div>

<?php include "../includes/admin_footer.php"; ?>