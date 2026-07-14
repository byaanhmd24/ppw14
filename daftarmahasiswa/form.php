<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Form Tambah Mahasiswa</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: Arial, Helvetica, sans-serif;
      background-color: #f4f6f8;
      margin: 0;
      padding: 40px 20px;
      color: #2c3e50;
    }

    .container {
      max-width: 450px;
      margin: 0 auto;
      background-color: #ffffff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-size: 14px;
      font-weight: bold;
    }

    input[type="text"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 16px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    input[type="text"]:focus {
      outline: none;
      border-color: #3498db;
    }

    input[type="submit"] {
      width: 100%;
      background-color: #3498db;
      color: #ffffff;
      border: none;
      padding: 12px;
      border-radius: 6px;
      font-size: 15px;
      cursor: pointer;
      transition: background-color 0.2s ease;
    }

    input[type="submit"]:hover {
      background-color: #2980b9;
    }

    .pesan {
      text-align: center;
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 16px;
      font-size: 14px;
    }

    .sukses {
      background-color: #d4edda;
      color: #155724;
    }

    .gagal {
      background-color: #f8d7da;
      color: #721c24;
    }

    .kembali {
      display: block;
      text-align: center;
      margin-top: 12px;
      color: #3498db;
      text-decoration: none;
      font-size: 14px;
    }

    .kembali:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Form Tambah Mahasiswa</h2>

    <?php
    if (isset($_POST['simpan'])) {
      $nama = $_POST['nama'];
      $jurusan = $_POST['jurusan'];

      $sql = "INSERT INTO mahasiswa (nama, jurusan) VALUES ('$nama', '$jurusan')";
      $hasil = mysqli_query($koneksi, $sql);

      if ($hasil) {
        echo "<div class='pesan sukses'>Data berhasil disimpan!</div>";
        echo "<a class='kembali' href='index.php'>&larr; Lihat daftar mahasiswa</a>";
      } else {
        echo "<div class='pesan gagal'>Gagal menyimpan data: " . mysqli_error($koneksi) . "</div>";
      }
    }
    ?>

    <form method="post">
      <label for="nama">Nama</label>
      <input type="text" id="nama" name="nama" required>

      <label for="jurusan">Jurusan</label>
      <input type="text" id="jurusan" name="jurusan" required>

      <input type="submit" name="simpan" value="Simpan">
    </form>

    <a class="kembali" href="index.php">&larr; Kembali ke daftar mahasiswa</a>
  </div>
</body>
</html>
