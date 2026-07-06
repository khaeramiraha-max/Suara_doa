<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_suara_doa";

$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi untuk memastikan tidak ada error
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>