<?php
include "../config/db.php";

$user = $_POST['username'];
$pass = hash('sha256', $_POST['password']);

$q = $conn->query("SELECT * FROM users WHERE username='$user' AND password='$pass'");

if ($q->num_rows == 1) {
    $_SESSION['user'] = $user;
    header("Location: ../pages/dashboard.php");
} else {
    echo "<script>alert('Invalid Login'); window.history.back();</script>";
}
?>