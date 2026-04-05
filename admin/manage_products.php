

<?php
$title = 'Manage Products';
require_once '../includes/header.php';
require_once '../db/conn.php';

if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header('Location: ../loginform.php');
    exit();
}

if (isset($_GET['delete'])) {
    $del_id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id = '$del_id'");
    header('Location: manage_products.php');
    exit();
}

$result = mysqli_query($conn,
    "SELECT products.*, users.username AS seller
     FROM products
     JOIN users ON products.seller_id = users.id
     ORDER BY products.created_at DESC");
?>

<h2>Manage Products</h2>
<a href="add_product.php" class="btn btn-primary mb-3">+ Add New</a>

<table class="table table-striped table-bordered align-middle">
    <thead class="table-dark">
        <tr>
            <th>#</th><th>Name</th><th>Category</th><th>Condition</th>
            <th>Price</th><th>Stock</th><th>Seller</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php if ($result && mysqli_num_rows($result) > 0):
        while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['category']); ?></td>
            <td><?php echo htmlspecialchars($row['condition']); ?></td>
            <td>$<?php echo number_format($row['price'], 2); ?></td>
            <td><?php echo $row['stock']; ?></td>
            <td><?php echo htmlspecialchars($row['seller']); ?></td>
            <td>
                <a href="edit_product.php?id=<?php echo $row['id']; ?>"
                   class="btn btn-sm btn-warning me-1">Edit</a>
                <a href="manage_products.php?delete=<?php echo $row['id']; ?>"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Delete this product?')">Delete</a>
            </td>
        </tr>
    <?php endwhile; else: ?>
        <tr><td colspan="8" class="text-muted">No products yet.</td></tr>
    <?php endif; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>