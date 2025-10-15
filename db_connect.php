<?php
// db_connect.php
$host = "localhost";      // XAMPP default
$user = "root";           // default MySQL user
$pass = "";               // leave blank in XAMPP unless you set a password
$db   = "pos_restaurant"; // change if your DB name differs

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>