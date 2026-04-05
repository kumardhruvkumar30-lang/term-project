<?php
require_once './db/conn.php';

$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

mysqli_query($conn, "DELETE FROM users WHERE username = 'admin'");

$sql = "INSERT INTO users (first_name, last_name, username, email, password, is_admin) 
        VALUES ('Admin', 'User', 'admin', 'admin@marketplace.com', '$hash', 1)";

if (mysqli_query($conn, $sql)) {
    echo "Done! Now login with:<br>";
    echo "Email: admin@marketplace.com<br>";
    echo "Password: admin123";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>