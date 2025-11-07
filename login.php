<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "uesr");

if ($_POST) {
  $us = $_POST['username'];
  $pass = $_POST['password'];
  $qrl = mysqli_query($conn, "SELECT * FROM user WHERE username='$us' AND password='$pass'");
  if (mysqli_num_rows($qrl) == 1) {
    $_SESSION['username'] = $us;
    header("Location: profile.php");
  } else {
    echo "Login failed";
  }
}
?>
<form method="post">
  Username: <input name="username"><br>
  Password: <input name="password" type="password"><br>
  <input type="submit" value="Login">
</form>
