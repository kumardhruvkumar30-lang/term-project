<?php
$title = 'Edit Product';
require_once '../includes/header.php';
require_once '../db/conn.php';

if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header('Location: ../loginform.php');
    exit();
}

$id     = (int) $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id' LIMIT 1");

if (!$result || mysqli_num_rows($result) === 0) {
    echo '<div class="alert alert-danger">Product not found.</div>';
    require_once '../includes/footer.php';
    exit();
}
$p = mysqli_fetch_assoc($result);
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = mysqli_real_escape_string($conn, trim($_POST['name']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $price       = (float) $_POST['price'];
    $category    = mysqli_real_escape_string($conn, trim($_POST['category']));
    $condition   = mysqli_real_escape_string($conn, trim($_POST['condition']));
    $stock       = (int) $_POST['stock'];
    $image_url   = $p['image_url'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $filename = uniqid('product_') . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $filename)) {
                $image_url = 'uploads/' . $filename;
            }
        }
    }

    $sql = "UPDATE products SET
                name        = '$name',
                description = '$description',
                price       = '$price',
                category    = '$category',
                `condition` = '$condition',
                stock       = '$stock',
                image_url   = '$image_url'
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        $success = 'Product updated successfully.';
        $p = array_merge($p, compact('name','description','price','category','condition','stock','image_url'));
    } else {
        $error = 'Error: ' . mysqli_error($conn);
    }
}
?>

<h2>Edit Product #<?php echo $id; ?></h2>
<?php if ($error)   echo "<div class='alert alert-danger'>$error</div>"; ?>
<?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>

<form method="post" enctype="multipart/form-data" style="max-width:640px;">
    <div class="mb-3">
        <label class="form-label">Name *</label>
        <input type="text" name="name" class="form-control"
               value="<?php echo htmlspecialchars($p['name']); ?>" required />
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3">
            <?php echo htmlspecialchars($p['description']); ?>
        </textarea>
    </div>
    <div class="row mb-3">
        <div class="col">
            <label class="form-label">Price ($) *</label>
            <input type="number" name="price" class="form-control"
                   step="0.01" min="0.01" value="<?php echo $p['price']; ?>" required />
        </div>
        <div class="col">
            <label class="form-label">Stock *</label>
            <input type="number" name="stock" class="form-control"
                   min="0" value="<?php echo $p['stock']; ?>" required />
        </div>
    </div>
    <div class="row mb-3">
        <div class="col">
            <label class="form-label">Category *</label>
            <select name="category" class="form-select" required>
                <?php foreach (['Electronics','Clothing','Books','Vinyl Records','CDs','Collectibles','Furniture','Other'] as $cat): ?>
                <option <?php echo $p['category'] === $cat ? 'selected' : ''; ?>>
                    <?php echo $cat; ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col">
            <label class="form-label">Condition *</label>
            <select name="condition" class="form-select" required>
                <?php foreach (['New','Like New','Good','Fair','Poor'] as $cond): ?>
                <option <?php echo $p['condition'] === $cond ? 'selected' : ''; ?>>
                    <?php echo $cond; ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Image (leave blank to keep current)</label>
        <?php if ($p['image_url']): ?>
            <p><img src="../<?php echo htmlspecialchars($p['image_url']); ?>"
                    height="80" class="rounded mb-2"></p>
        <?php endif; ?>
        <input type="file" name="image" class="form-control" accept="image/*" />
    </div>
    <button type="submit" class="btn btn-primary">Save Changes</button>
    <a href="manage_products.php" class="btn btn-outline-secondary ms-2">Cancel</a>
</form>

<?php require_once '../includes/footer.php'; ?>