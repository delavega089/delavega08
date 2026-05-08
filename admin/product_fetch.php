<?php
require "../config/db.php";

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");

if (!$result) {
    echo "<tr><td colspan='6' class='text-center text-danger'>Failed to load products</td></tr>";
    exit;
}

if ($result->num_rows === 0) {
    echo "<tr><td colspan='6' class='text-center'>No products found</td></tr>";
    exit;
}

while ($row = $result->fetch_assoc()):
?>
<tr id="row-<?= (int)$row['id'] ?>">

    <td><?= (int)$row['id'] ?></td>

    <td class="text-center">
        <img 
            src="/ecommerce/uploads/products/<?= htmlspecialchars($row['image'] ?? 'default.png') ?>" 
            width="60" 
            height="60"
            style="object-fit: cover;"
            alt="Product Image"
        >
    </td>

    <td><?= htmlspecialchars($row['name'] ?? '') ?></td>

    <td>₱<?= number_format((float)($row['price'] ?? 0), 2) ?></td>

    <td><?= (int)($row['stock'] ?? 0) ?></td>

    <td class="text-center">

        <!-- Update Button -->
        <button 
            type="button"
            class="btn btn-warning btn-sm"
            onclick="editProduct(<?= (int)$row['id'] ?>)"
            title="Update Product"
        >
            <i class="fa fa-edit"></i>
        </button>

        <!-- Delete Button -->
        <button 
            type="button"
            class="btn btn-danger btn-sm"
            onclick="deleteProduct(<?= (int)$row['id'] ?>)"
            title="Delete Product"
        >
            <i class="fa fa-trash"></i>
        </button>

    </td>

</tr>
<?php endwhile; ?>