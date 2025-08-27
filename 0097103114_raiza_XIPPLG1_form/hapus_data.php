<?php
include "koneksi.php";
$id = $_GET['id'];

$sql = "DELETE FROM siswa WHERE id='$id'";
if (mysqli_query($koneksi, $sql)) {
    header("Location: tampil_data.php");
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>