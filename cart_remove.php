<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: loginform.php');
    exit();
}
require_once './db/conn.php';

$cart_id = (int) $_GET['id'];
$user_id = $_SESSION['user_id'];

mysqli_query($conn, "DELETE FROM cart WHERE id='$cart_id' AND user_id='$user_id'");

header('Location: cart.php');
exit();
?>