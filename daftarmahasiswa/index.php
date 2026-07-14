<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Daftar Mahasiswa</title>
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
      max-width: 700px;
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

    .btn-tambah {
      display: inline-block;
      background-color: #3498db;
      color: #ffffff;
      text-decoration: none;
      padding: 10px 18px;
      border-radius: 6px;
      font-size: 14px;
      margin-bottom: 20px;
      transition: background-color 0.2s ease;
    }

    .btn-tambah:hover {
      background-color: #2980b9;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 10px 12px;
      text-align: left;
      border-bottom: 1px solid #e0e0e0;
    }

    th {
      background-color: #3498db;
      color: #ffffff;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    tr:hover {
      background-color: #eef6fc;
    }

    .kosong {
      text-align: center;
      color: #888;
      padding: 20px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Daftar Mahasiswa</h2>
    <a class="btn-tambah" href="form.php">+ Tambah Mahasiswa</a>

    <table>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Jurusan</th>
      </tr>

      <?php
      $query = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
      $no = 1;

      if (mysqli_num_rows($query) > 0) {
        while ($data = mysqli_fetch_assoc($query)) {
          echo "<tr>
                  <td>$no</td>
                  <td>{$data['nama']}</td>
                  <td>{$data['jurusan']}</td>
                </tr>";
          $no++;
        }
      } else {
        echo "<tr><td colspan='3' class='kosong'>Belum ada data mahasiswa</td></tr>";
      }
      ?>
    </table>
  </div>
</body>
</html>
