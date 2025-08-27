<?php
include "koneksi.php";

$nama   = $_POST['nama'];
$email  = $_POST['email'];
$alamat = $_POST['alamat'];

$sql = "INSERT INTO siswa (nama, email, alamat) VALUES ('$nama','$email','$alamat')";
if (mysqli_query($koneksi, $sql)) {
    echo "<script>
            alert('Data berhasil disimpan!');
            window.location.href='tampil_data.php';
          </script>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
}
?>
