<?php
$servername = "localhost";
$username = "xirpl1-10";
$password = "0096607724";
$database = "db_xirpl1-10_1"; // ganti sesuai nama database kamu

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
