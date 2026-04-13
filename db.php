<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "pweb-modul-6";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (mysqli_connect_errno()) {
  die("Koneksi Gagal : " . mysqli_connect_error());
}
?>