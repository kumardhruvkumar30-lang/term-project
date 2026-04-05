<?php
$title = 'Admin Dashboard';
require_once '../includes/header.php';
require_once '../db/conn.php';

if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header('Location: ../loginform.php');
    exit();
}

$totalUsers    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users"))['c'];
$totalProducts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM products"))['c'];
$totalOrders   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders"))['c'];
$totalRevenue  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_price) AS c FROM orders"))['c'];

$orders = mysqli_query($conn,
    "SELECT orders.id, users.username, orders.total_price, orders.order_date, orders.status
     FROM orders JOIN users ON orders.user_id = users.id
     ORDER BY orders.order_date DESC LIMIT 10");
?>

<h2 class="mb-4">Admin Dashboard</h2>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body"><h6 class="card-title">Users</h6>
                <h2><?php echo $totalUsers; ?></h2></div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body"><h6 class="card-title">Listings</h6>
                <h2><?php echo $totalProducts; ?></h2></div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body"><h6 class="card-title">Orders</h6>
                <h2><?php echo $totalOrders; ?></h2></div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card text-white bg-dark">
            <div class="card-body"><h6 class="card-title">Revenue</h6>
                <h2>$<?php echo number_format($totalRevenue ?? 0, 2); ?></h2></div>
        </div>
    </div>
</div>

<div class="mb-4 d-flex gap-2 flex-wrap">
    <a href="add_product.php" class="btn btn-primary">+ Add Product</a>
    <a href="manage_products.php" class="btn btn-outline-primary">Manage Products</a>
    <a href="manage_users.php" class="btn btn-outline-secondary">Manage Users</a>
</div>

<h5>Recent Orders</h5>
<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr><th>#</th><th>User</th><th>Total</th><th>Date</th><th>Status</th></tr>
    </thead>
    <tbody>
    <?php if ($orders && mysqli_num_rows($orders) > 0):
        while ($row = mysqli_fetch_assoc($orders)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['username']); ?></td>
            <td>$<?php echo number_format($row['total_price'], 2); ?></td>
            <td><?php echo $row['order_date']; ?></td>
            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['status']); ?></span></td>
        </tr>
    <?php endwhile; else: ?>
        <tr><td colspan="5" class="text-muted">No orders yet.</td></tr>
    <?php endif; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>
