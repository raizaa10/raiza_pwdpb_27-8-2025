<?php
$host = "localhost";
$user = "root";
$password = "razaki??_170309";
$database = "db_siswa";

$koneksi = mysqli_connect($host, $user, $password, $database);

// cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
