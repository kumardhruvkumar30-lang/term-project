<?php
    $servername = "localhost";
    $username   = "root";
    $password   = "";        // XAMPP default is empty
    $dbname     = "marketplace";

    $conn = mysqli_connect($servername, $username, $password, $dbname);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
?>