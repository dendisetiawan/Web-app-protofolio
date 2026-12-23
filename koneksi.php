<?php
$host     = "localhost";
$username = "root";
$password = ""; // Default XAMPP biasanya kosong
$database = "db_wanter"; // Ganti dengan nama database kamu

$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi jika gagal
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>