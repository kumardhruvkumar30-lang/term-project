<?php
$title = 'Welcome!';
require_once './includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: loginform.php');
    exit();
}
?>

<div class="text-center py-5">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>! 🎉</h1>
    <p class="lead">You are now logged in to MarketPlace.</p>
    <a href="products.php" class="btn btn-primary me-2">Browse Listings</a>
    <a href="admin/add_product.php" class="btn btn-outline-secondary">Sell an Item</a>
</div>

<?php require_once './includes/footer.php'; ?>