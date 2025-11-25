<?php
$host = "localhost";
$user = "root";   // default user XAMPP/MAMP
$pass = "";       // kosong kalau tidak ada password
$db = "awanspeeds";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>