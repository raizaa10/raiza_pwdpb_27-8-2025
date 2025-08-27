<?php
include 'koneksi.php';

$query = "SELECT * FROM siswa";
$result = $koneksi->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #a8e063, #56ab2f); /* gradasi hijau */
            padding: 40px 20px;
        }

        h2 {
            color: #1a3d1a;
            text-align: center;
            margin-bottom: 30px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }

        .tambah-btn {
            display: inline-block;
            padding: 10px 20px;
            background: #4caf50;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        .tambah-btn:hover {
            background: #1a531dff;
        }

        table {
            border-collapse: collapse;
            width: 90%;
            max-width: 1000px;
            margin: 0 auto;
            background: #e6f2e6;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
        }

        th {
            background: linear-gradient(90deg, #56ab2f, #a8e063);
            color: #fff;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background: #f2fff2;
        }

        tr:hover {
            background: #c8f0c8;
            transition: 0.3s;
        }

        .aksi a {
            padding: 5px 10px;
            border-radius: 5px;
            color: #fff;
            font-size: 0.9em;
            transition: 0.3s;
            text-decoration: none;
        }
        .aksi a.edit {
            background: #4caf50;
        }
        .aksi a.edit:hover {
            background: #388e3c;
        }
        .aksi a.hapus {
            background: #f44336;
        }
        .aksi a.hapus:hover {
            background: #d32f2f;
        }

    </style>
</head>
<body>
    <h2>Data Siswa</h2>
    <div style="text-align: center; margin-bottom: 20px;">
        <a href="tambah_data.php" class="tambah-btn">+ Tambah Data</a>
    </div>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['nama']."</td>
                        <td>".$row['email']."</td>
                        <td>".$row['alamat']."</td>
                        <td class='aksi'>
                            <a href='edit_data.php?id=".$row['id']."' class='edit'>Edit</a> 
                            <a href='hapus_data.php?id=".$row['id']."' class='hapus' onclick=\"return confirm('Yakin hapus data ini?');\">Hapus</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5' style='text-align:center;'>Tidak ada data</td></tr>";
        }
        ?>
    </table>
</body>
</html>
