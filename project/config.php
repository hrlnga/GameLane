<?php
$conn = mysqli_connect("localhost", "root", "", "page_db");

if (!$conn) {
  die("❌ Gagal koneksi: " . mysqli_connect_error());
}
?>
