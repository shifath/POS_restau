<?php
session_start();
if (!isset($_SESSION['user_code'])) {
  echo '<script>alert("Please log in first."); window.location.href="login.php";</script>';
  exit();
}
?>
