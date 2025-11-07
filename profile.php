<?php
session_start();
if (!isset($_SESSION['username'])) header("Location: login.php");

$conn = mysqli_connect("localhost", "root", "", "uesr");
$us = $_SESSION['username'];
$r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM user WHERE username='$us'"));
?>
<h2>Profile</h2>
Username: <?php echo $r['username']; ?><br>
Email: <?php echo $r['email']; ?><br><br>

<form method="post" action="update_profile.php">
  New Email: <input name="email" value="<?php echo $r['email']; ?>">
  <input type="submit" value="Update">
</form>
