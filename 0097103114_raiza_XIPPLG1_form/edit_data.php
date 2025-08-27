<?php
include "koneksi.php";
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Siswa</title>
</head>
<body>
    <h2>Edit Data Siswa</h2>
    <form action="proses_edit.php" method="post">
        <input type="hidden" name="id" value="<?= $row['id']; ?>">
        Nama: <input type="text" name="nama" value="<?= $row['nama']; ?>" required><br><br>
        Email: <input type="email" name="email" value="<?= $row['email']; ?>" required><br><br>
        Alamat: <textarea name="alamat" required><?= $row['alamat']; ?></textarea><br><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>