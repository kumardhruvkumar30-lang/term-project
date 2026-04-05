<?php
$title = 'Lab Solutions';
require_once './includes/header.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'You must be logged in to view Lab Solutions.';
    header('Location: loginform.php');
    exit();
}
?>

<h2>Lab Solutions</h2>
<p class="text-muted">Member area — logged in as
    <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>.
</p>
<hr />
<p>Lab solutions content goes here.</p>

<?php require_once './includes/footer.php'; ?>