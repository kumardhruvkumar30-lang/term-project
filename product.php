<?php
$title = 'Product Details';
require_once './includes/header.php';
require_once './db/conn.php';

$id     = (int) $_GET['id'];
$sql    = "SELECT products.*, users.username AS seller
           FROM products
           JOIN users ON products.seller_id = users.id
           WHERE products.id = '$id'
           LIMIT 1";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    echo '<div class="alert alert-danger">Product not found.</div>';
    require_once './includes/footer.php';
    exit();
}
$p = mysqli_fetch_assoc($result);
?>

<div class="row g-4">
    <div class="col-md-5">
        <img src="<?php echo htmlspecialchars($p['image_url'] ?: 'img/placeholder.jpg'); ?>"
             class="img-fluid rounded shadow" alt="<?php echo htmlspecialchars($p['name']); ?>">
    </div>
    <div class="col-md-7">
        <h2><?php echo htmlspecialchars($p['name']); ?></h2>
        <p class="text-muted mb-1">
            Category: <strong><?php echo htmlspecialchars($p['category']); ?></strong> &nbsp;|&nbsp;
            Condition: <strong><?php echo htmlspecialchars($p['condition']); ?></strong>
        </p>
        <p class="text-muted mb-3">
            Sold by: <strong><?php echo htmlspecialchars($p['seller']); ?></strong>
        </p>
        <h3 class="text-success">$<?php echo number_format($p['price'], 2); ?></h3>
        <p><?php echo nl2br(htmlspecialchars($p['description'])); ?></p>
        <p class="text-muted small">Stock: <?php echo (int)$p['stock']; ?> available</p>

        <?php if (isset($_SESSION['user_id'])): ?>
            <form method="post" action="cart_add.php">
                <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                <button type="submit" class="btn btn-primary btn-lg">Add to Cart 🛒</button>
            </form>
        <?php else: ?>
            <a href="loginform.php" class="btn btn-outline-primary btn-lg">Login to Buy</a>
        <?php endif; ?>

        <a href="products.php" class="btn btn-outline-secondary mt-2">← Back to Listings</a>
    </div>
</div>

<?php require_once './includes/footer.php'; ?>