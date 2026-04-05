<?php
$title = 'Manage Users';
require_once '../includes/header.php';
require_once '../db/conn.php';

if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header('Location: ../loginform.php');
    exit();
}

if (isset($_GET['delete'])) {
    $del_id = (int) $_GET['delete'];
    if ($del_id !== (int) $_SESSION['user_id']) {
        mysqli_query($conn, "DELETE FROM users WHERE id = '$del_id'");
    }
    header('Location: manage_users.php');
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");
?>

<h2>Manage Users</h2>

<table class="table table-striped table-bordered align-middle">
    <thead class="table-dark">
        <tr>
            <th>#</th><th>Name</th><th>Username</th><th>Email</th>
            <th>Admin?</th><th>Joined</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php if ($result && mysqli_num_rows($result) > 0):
        while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
            <td><?php echo htmlspecialchars($row['username']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo $row['is_admin'] ? '✅ Yes' : 'No'; ?></td>
            <td><?php echo $row['created_at']; ?></td>
            <td>
                <?php if ($row['id'] !== (int) $_SESSION['user_id']): ?>
                <a href="manage_users.php?delete=<?php echo $row['id']; ?>"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Delete this user?')">Delete</a>
                <?php else: ?>
                <span class="text-muted small">You</span>
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; else: ?>
        <tr><td colspan="7" class="text-muted">No users found.</td></tr>
    <?php endif; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>