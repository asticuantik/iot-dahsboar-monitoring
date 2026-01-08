<?php
$host = "localhost"; // Sesuaikan port XAMPP kamu
$user = "root";
$pass = "";
$db   = "iot_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
?>