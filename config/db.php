<?php
$conn = new mysqli("localhost","root","","cricket_odi_manager");
if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}
session_start();
?>