<?php
$title = 'Checkout';
require_once './includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: loginform.php');
    exit();
}

require_once './db/conn.php';
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cartResult = mysqli_query($conn,
        "SELECT cart.quantity, products.price, products.id AS product_id
         FROM cart
         JOIN products ON cart.product_id = products.id
         WHERE cart.user_id = '$user_id'");

    $total = 0;
    $items = [];
    while ($r = mysqli_fetch_assoc($cartResult)) {
        $total  += $r['price'] * $r['quantity'];
        $items[] = $r;
    }

    if (!count($items)) { header('Location: cart.php'); exit(); }

    mysqli_query($conn,
        "INSERT INTO orders (user_id, total_price) VALUES ('$user_id', '$total')");
    $order_id = mysqli_insert_id($conn);

    foreach ($items as $item) {
        $pid   = $item['product_id'];
        $qty   = $item['quantity'];
        $price = $item['price'];
        mysqli_query($conn,
            "INSERT INTO order_items (order_id, product_id, quantity, unit_price)
             VALUES ('$order_id', '$pid', '$qty', '$price')");
    }

    mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'");
    $_SESSION['success'] = "Order #$order_id placed successfully! 🎉";
    header('Location: index.php');
    exit();
}

$result = mysqli_query($conn,
    "SELECT cart.quantity, products.name, products.price
     FROM cart JOIN products ON cart.product_id = products.id
     WHERE cart.user_id = '$user_id'");
$total = 0;
?>

<h2>Checkout</h2>

<?php if ($result && mysqli_num_rows($result) > 0): ?>
<table class="table">
    <thead class="table-dark">
        <tr><th>Item</th><th>Qty</th><th>Subtotal</th></tr>
    </thead>
    <tbody>
    <?php while ($row = mysqli_fetch_assoc($result)):
        $subtotal = $row['price'] * $row['quantity'];
        $total   += $subtotal;
    ?>
        <tr>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td>$<?php echo number_format($subtotal, 2); ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="2" class="text-end fw-bold">Total</td>
            <td class="fw-bold text-success">$<?php echo number_format($total, 2); ?></td>
        </tr>
    </tfoot>
</table>

<form method="post">
    <button type="submit" class="btn btn-success btn-lg">Place Order</button>
    <a href="cart.php" class="btn btn-outline-secondary btn-lg ms-2">Back to Cart</a>
</form>

<?php else: ?>
    <p>Your cart is empty.</p>
<?php endif; ?>

<?php require_once './includes/footer.php'; ?>