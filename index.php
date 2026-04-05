<?php
$title = 'MarketPlace – Buy & Sell Second-Hand Items';
require_once './includes/header.php';
require_once './db/conn.php';

$sql    = "SELECT * FROM products ORDER BY created_at DESC LIMIT 8";
$result = mysqli_query($conn, $sql);
?>

<div class="p-5 mb-4 bg-dark text-white rounded-3 text-center">
    <h1 class="display-5 fw-bold">Buy &amp; Sell Second-Hand Items</h1>
    <p class="lead">Electronics, clothing, books, vinyl records, collectibles and more.</p>
    <a href="products.php" class="btn btn-primary btn-lg me-2">Browse Listings</a>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="admin/add_product.php" class="btn btn-outline-light btn-lg">Sell an Item</a>
    <?php else: ?>
        <a href="signupform.php" class="btn btn-outline-light btn-lg">Start Selling</a>
    <?php endif; ?>
</div>

<h3 class="mb-3">Latest Listings</h3>
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4 mb-5">
<?php if ($result && mysqli_num_rows($result) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <div class="col">
        <div class="card h-100 product-card">
            <img src="<?php echo htmlspecialchars($row['image_url'] ?: 'img/placeholder.jpg'); ?>"
                 class="card-img-top" alt="<?php echo htmlspecialchars($row['name']); ?>">
            <div class="card-body">
                <h6 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h6>
                <p class="text-muted small mb-1"><?php echo htmlspecialchars($row['category']); ?></p>
                <p class="fw-bold text-success">$<?php echo number_format($row['price'], 2); ?></p>
            </div>
            <div class="card-footer">
                <a href="product.php?id=<?php echo $row['id']; ?>"
                   class="btn btn-sm btn-outline-primary w-100">View Details</a>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
<?php else: ?>
    <div class="col-12">
        <p class="text-muted">No listings yet. <a href="signupform.php">Sign up</a> and be the first to sell!</p>
    </div>
<?php endif; ?>
</div>

<?php require_once './includes/footer.php'; ?>