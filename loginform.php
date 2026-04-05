<?php
$title = 'Login';
require_once './includes/header.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
?>

<div class="auth-wrapper">
    <h2>Login</h2>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger flash">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success flash">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <form method="post" action="login.php">
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control" id="email" name="email"
                   placeholder="you@example.com" required />
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password"
                   placeholder="••••••••" required />
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>

    <hr />
    <p class="text-center mb-0">
        Don't have an account? <a href="signupform.php">Sign Up</a>
    </p>
</div>

<?php require_once './includes/footer.php'; ?>