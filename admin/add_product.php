<?php
$title = 'Add Product';
require_once '../includes/header.php';
require_once '../db/conn.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../loginform.php');
    exit();
}

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $seller_id   = $_SESSION['user_id'];
    $name        = mysqli_real_escape_string($conn, trim($_POST['name']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $price       = (float) $_POST['price'];
    $category    = mysqli_real_escape_string($conn, trim($_POST['category']));
    $condition   = mysqli_real_escape_string($conn, trim($_POST['condition']));
    $stock       = (int) $_POST['stock'];
    $image_url   = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext     = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($ext, $allowed)) {
            $filename = uniqid('product_') . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $filename)) {
                $image_url = 'uploads/' . $filename;
            }
        } else {
            $error = 'Only JPG, PNG, GIF, or WEBP images are allowed.';
        }
    }

    if (empty($error) && !empty($name) && !empty($category) && $price > 0) {
        $sql = "INSERT INTO products
                    (seller_id, name, description, price, image_url, category, `condition`, stock)
                VALUES
                    ('$seller_id','$name','$description','$price','$image_url','$category','$condition','$stock')";
        if (mysqli_query($conn, $sql)) {
            $success = 'Product listed successfully!';
        } else {
            $error = 'Error: ' . mysqli_error($conn);
        }
    } elseif (empty($error)) {
        $error = 'Please fill in all required fields.';
    }
}
?>

<h2>Add a New Listing</h2>
<?php if ($error)   echo "<div class='alert alert-danger'>$error</div>"; ?>
<?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>

<form method="post" enctype="multipart/form-data" style="max-width:640px;">
    <div class="mb-3">
        <label class="form-label">Product Name *</label>
        <input type="text" name="name" class="form-control" required />
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
    </div>
    <div class="row mb-3">
        <div class="col">
            <label class="form-label">Price ($) *</label>
            <input type="number" name="price" class="form-control" step="0.01" min="0.01" required />
        </div>
        <div class="col">
            <label class="form-label">Stock *</label>
            <input type="number" name="stock" class="form-control" value="1" min="1" required />
        </div>
    </div>
    <div class="row mb-3">
        <div class="col">
            <label class="form-label">Category *</label>
            <select name="category" class="form-select" required>
                <option value="" disabled selected>Choose…</option>
                <option>Electronics</option>
                <option>Clothing</option>
                <option>Books</option>
                <option>Vinyl Records</option>
                <option>CDs</option>
                <option>Collectibles</option>
                <option>Furniture</option>
                <option>Other</option>
            </select>
        </div>
        <div class="col">
            <label class="form-label">Condition *</label>
            <select name="condition" class="form-select" required>
                <option value="" disabled selected>Choose…</option>
                <option>New</option>
                <option>Like New</option>
                <option>Good</option>
                <option>Fair</option>
                <option>Poor</option>
            </select>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Product Image</label>
        <input type="file" name="image" class="form-control" accept="image/*" />
    </div>
    <button type="submit" class="btn btn-primary">List Item</button>
    <a href="dashboard.php" class="btn btn-outline-secondary ms-2">Cancel</a>
</form>

<?php require_once '../includes/footer.php'; ?>