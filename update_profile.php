<?php
session_start();
if (!isset($_SESSION['username'])) header("Location: login.php");

$conn = mysqli_connect("localhost", "root", "", "uesr");
$us = $_SESSION['username'];
$em = $_POST['email'];

mysqli_query($conn, "UPDATE user SET email='$em' WHERE username='$us'");
header("Location: profile.php");
?>
