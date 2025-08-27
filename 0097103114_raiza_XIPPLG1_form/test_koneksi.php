<?php
include 'koneksi.php';

if ($koneksi) {
    echo "Koneksi berhasil!";
} else {
    echo "Koneksi gagal!";
}
?>