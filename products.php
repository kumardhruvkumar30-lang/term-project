<?php
$title = 'Browse Listings';
require_once './includes/header.php';
require_once './db/conn.php';

$category = isset($_GET['category'])
    ? mysqli_real_escape_string($conn, $_GET['category']) : '';
$where    = $category ? "WHERE category = '$category'" : '';

$sql    = "SELECT * FROM products $where ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

$catResult  = mysqli_query($conn, "SELECT DISTINCT category FROM products ORDER BY category");
$categories = [];
if ($catResult) {
    while ($c = mysqli_fetch_assoc($catResult)) {
        $categories[] = $c['category'];
    }
}
?>

<h2>Browse Listings</h2>

<div class="mb-4">
    <a href="products.php"
       class="btn btn-sm <?php echo !$category ? 'btn-dark' : 'btn-outline-dark'; ?> me-1">All</a>
    <?php foreach ($categories as $cat): ?>
        <a href="products.php?category=<?php echo urlencode($cat); ?>"
           class="btn btn-sm <?php echo $category === $cat ? 'btn-dark' : 'btn-outline-dark'; ?> me-1">
            <?php echo htmlspecialchars($cat); ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
<?php if ($result && mysqli_num_rows($result) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <div class="col">
        <div class="card h-100 product-card">
            <img src="<?php echo htmlspecialchars($row['image_url'] ?: 'img/placeholder.jpg'); ?>"
                 class="card-img-top" alt="<?php echo htmlspecialchars($row['name']); ?>">
            <div class="card-body">
                <h6 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h6>
                <p class="text-muted small mb-1">
                    <?php echo htmlspecialchars($row['category']); ?> &bull;
                    <?php echo htmlspecialchars($row['condition']); ?>
                </p>
                <p class="fw-bold text-success mb-0">
                    $<?php echo number_format($row['price'], 2); ?>
                </p>
            </div>
            <div class="card-footer d-flex gap-2">
                <a href="product.php?id=<?php echo $row['id']; ?>"
                   class="btn btn-sm btn-outline-primary flex-grow-1">Details</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                <form method="post" action="cart_add.php">
                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" class="btn btn-sm btn-primary">Add to Cart</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
<?php else: ?>
    <div class="col-12"><p class="text-muted">No listings found.</p></div>
<?php endif; ?>
</div>

<?php require_once './includes/footer.php'; ?>