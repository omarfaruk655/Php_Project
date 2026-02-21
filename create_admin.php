<?php
include 'includes/db.php';

$name     = "Admin";
$email    = "admin@wanderlog.com";
$password = md5("123456");

$sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";

if (mysqli_query($conn, $sql)) {
    echo "Admin Created Successfully! Email: admin@wanderlog.com | Password: 123456";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
