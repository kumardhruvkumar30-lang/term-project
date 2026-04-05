<?php
$title = 'Your Cart';
require_once './includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: loginform.php');
    exit();
}

require_once './db/conn.php';
$user_id = $_SESSION['user_id'];

$sql = "SELECT cart.id AS cart_id, products.name, products.price,
               products.image_url, cart.quantity, products.id AS product_id
        FROM cart
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id = '$user_id'";
$result = mysqli_query($conn, $sql);
$total  = 0;
?>

<h2>Your Cart</h2>

<?php if ($result && mysqli_num_rows($result) > 0): ?>
<table class="table align-middle">
    <thead class="table-dark">
        <tr><th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr>
    </thead>
    <tbody>
    <?php while ($row = mysqli_fetch_assoc($result)):
        $subtotal = $row['price'] * $row['quantity'];
        $total   += $subtotal;
    ?>
        <tr>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td>$<?php echo number_format($row['price'], 2); ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td>$<?php echo number_format($subtotal, 2); ?></td>
            <td>
                <a href="cart_remove.php?id=<?php echo $row['cart_id']; ?>"
                   class="btn btn-sm btn-outline-danger">Remove</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" class="text-end fw-bold">Total:</td>
            <td colspan="2" class="fw-bold text-success">
                $<?php echo number_format($total, 2); ?>
            </td>
        </tr>
    </tfoot>
</table>
<a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>

<?php else: ?>
    <p class="text-muted">Your cart is empty. <a href="products.php">Keep browsing!</a></p>
<?php endif; ?>

<?php require_once './includes/footer.php'; ?>