<?php
require 'config.php';

$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Cek username sudah ada?
$cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
if (mysqli_num_rows($cek) > 0) {
  echo "Username sudah terdaftar. <a href='register.php'>Coba lagi</a>";
  exit;
}

// Simpan user baru
$insert = mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$password')");
if ($insert) {
  echo "Registrasi berhasil. <a href='login.php'>Login sekarang</a>";
} else {
  echo "Registrasi gagal!";
}
?>
