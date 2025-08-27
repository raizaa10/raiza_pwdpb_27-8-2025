<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Data Siswa</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background: #d4edda;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
  }
  .form-container {
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    width: 400px;
  }
  h2 { color: #155724; text-align: center; }
  label { font-weight: bold; display: block; margin-top: 10px; color: #155724; }
  input, textarea {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #155724;
    border-radius: 5px;
  }
  button {
    margin-top: 15px;
    width: 100%;
    padding: 10px;
    background: #28a745;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
  }
  button:hover { background: #218838; }
</style>
</head>
<body>
  <div class="form-container">
    <h2>Tambah Data Siswa</h2>
    <form action="proses_tambah.php" method="POST">
      <label for="nama">Nama</label>
      <input type="text" id="nama" name="nama" required>

      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>

      <label for="alamat">Alamat</label>
      <textarea id="alamat" name="alamat" required></textarea>

      <button type="submit">Tambah</button>
    </form>
  </div>
</body>
</html>
