<?php
session_start();
require 'config.php';

$username = $_POST['username'];
$password = $_POST['password'];

// Cari user
$user = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$data = mysqli_fetch_assoc($user);

if ($data && password_verify($password, $data['password'])) {
  $_SESSION['username'] = $username;
  header("Location: dashboard.php");
} else {
  echo "Login gagal. <a href='login.php'>Coba lagi</a>";
}
?>
