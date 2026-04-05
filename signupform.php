<?php
$title = 'Sign Up';
require_once './includes/header.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
?>

<div class="auth-wrapper" style="max-width:600px;">
    <h2>Create an Account</h2>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger flash">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <form method="post" action="signup.php">
        <div class="row mb-3">
            <div class="col">
                <label for="first_name" class="form-label">First Name</label>
                <input type="text" class="form-control" id="first_name" name="first_name" required />
            </div>
            <div class="col">
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="last_name" name="last_name" required />
            </div>
        </div>
        <div class="row mb-3">
            <div class="col">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required />
            </div>
            <div class="col">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" required />
            </div>
        </div>
        <div class="row mb-3">
            <div class="col">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required />
            </div>
            <div class="col">
                <label for="confirm_password" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="confirm_password"
                       name="confirm_password" required />
            </div>
        </div>
        <div id="pw-match-msg" class="mb-3"></div>

        <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <input type="text" class="form-control" id="address" name="address" required />
        </div>
        <div class="row mb-3">
            <div class="col">
                <label for="city" class="form-label">City</label>
                <input type="text" class="form-control" id="city" name="city" required />
            </div>
            <div class="col">
                <label for="province" class="form-label">Province</label>
                <select class="form-select" id="province" name="province" required>
                    <option value="" disabled selected>Select province</option>
                    <option>Alberta</option>
                    <option>British Columbia</option>
                    <option>Manitoba</option>
                    <option>New Brunswick</option>
                    <option>Newfoundland and Labrador</option>
                    <option>Northwest Territories</option>
                    <option>Nova Scotia</option>
                    <option>Nunavut</option>
                    <option>Ontario</option>
                    <option>Prince Edward Island</option>
                    <option>Quebec</option>
                    <option>Saskatchewan</option>
                    <option>Yukon</option>
                </select>
            </div>
            <div class="col">
                <label for="postal_code" class="form-label">Postal Code</label>
                <input type="text" class="form-control" id="postal_code" name="postal_code" required />
            </div>
        </div>

        <button type="submit" id="submit-btn" class="btn btn-primary w-100">Create Account</button>
    </form>

    <hr />
    <p class="text-center mb-0">
        Already have an account? <a href="loginform.php">Login</a>
    </p>
</div>

<script src="js/passwordcheck.js"></script>
<?php require_once './includes/footer.php'; ?>