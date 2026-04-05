<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo isset($title) ? htmlspecialchars($title) : 'Marketplace'; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="/marketplace/css/style.css" />
</head>
<body>

<header>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/marketplace/index.php">🛒 MarketPlace</a>
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navMain"
                aria-controls="navMain" aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="/marketplace/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/marketplace/products.php">Browse</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/marketplace/labsolutions.php">Lab Solutions</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/marketplace/cart.php">🛒 Cart</a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link text-light">
                            Hi, <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </span>
                    </li>
                    <?php if ($_SESSION['is_admin']): ?>
                    <li class="nav-item">
                        <a class="btn btn-warning btn-sm me-2" href="/marketplace/admin/dashboard.php">Admin</a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm" href="/marketplace/logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm me-2" href="/marketplace/loginform.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary btn-sm" href="/marketplace/signupform.php">Sign Up</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
</header>

<main class="container my-4">