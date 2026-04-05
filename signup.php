<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: signupform.php');
    exit();
}

require_once './db/conn.php';

$first_name  = mysqli_real_escape_string($conn, trim($_POST['first_name']));
$last_name   = mysqli_real_escape_string($conn, trim($_POST['last_name']));
$username    = mysqli_real_escape_string($conn, trim($_POST['username']));
$email       = mysqli_real_escape_string($conn, trim($_POST['email']));
$password    = trim($_POST['password']);
$confirm_pw  = trim($_POST['confirm_password']);
$address     = mysqli_real_escape_string($conn, trim($_POST['address']));
$city        = mysqli_real_escape_string($conn, trim($_POST['city']));
$province    = mysqli_real_escape_string($conn, trim($_POST['province']));
$postal_code = mysqli_real_escape_string($conn, trim($_POST['postal_code']));

if (empty($first_name) || empty($last_name) || empty($username) ||
    empty($email) || empty($password) || empty($confirm_pw)) {
    $_SESSION['error'] = 'Please fill in all required fields.';
    header('Location: signupform.php');
    exit();
}

if ($password !== $confirm_pw) {
    $_SESSION['error'] = 'Passwords do not match.';
    header('Location: signupform.php');
    exit();
}

if (strlen($password) < 6) {
    $_SESSION['error'] = 'Password must be at least 6 characters.';
    header('Location: signupform.php');
    exit();
}

$check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email' LIMIT 1");
if ($check && mysqli_num_rows($check) > 0) {
    $_SESSION['error'] = 'That email is already registered.';
    header('Location: signupform.php');
    exit();
}

$check2 = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username' LIMIT 1");
if ($check2 && mysqli_num_rows($check2) > 0) {
    $_SESSION['error'] = 'That username is already taken.';
    header('Location: signupform.php');
    exit();
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT, ['cost' => 12]);

$sql = "INSERT INTO users
            (first_name, last_name, username, email, password, address, city, province, postal_code)
        VALUES
            ('$first_name', '$last_name', '$username', '$email', '$hashedPassword',
             '$address', '$city', '$province', '$postal_code')";

if (mysqli_query($conn, $sql)) {
    $_SESSION['success'] = 'Account created! Please log in.';
    header('Location: loginform.php');
} else {
    $_SESSION['error'] = 'Error: ' . mysqli_error($conn);
    header('Location: signupform.php');
}
exit();
?>