<?php
$host = "localhost:3306";
$user = "root"; // user default XAMPP
$pass = "root";     // password default kosong
$db   = "perpustakaan"; // nama database

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}
?>