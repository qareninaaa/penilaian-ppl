<?php
require '../functions.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Pembeli</title>
  <style>
    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #eaf3fc;
      margin: 0;
      padding: 0;
      color: #2c3e50;
    }
    .container {
      width: 90%;
      margin: 30px auto;
      background: white;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }
    h2 {
      margin-bottom: 20px;
      color: #6840d8ff;
      text-align: center;
      font-size: 24px;
    }
    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      flex-wrap: wrap;
      gap: 10px;
    }
    .top-bar form {
      display: flex;
      gap: 8px;
    }
    .top-bar form input {
      padding: 10px 12px;
      width: 220px;
      border: 1px solid #5047caff;
      border-radius: 8px;
      font-size: 14px;
      transition: 0.3s;
    }
    .top-bar form input:focus {
      border-color: #5747b1ff;
      outline: none;
      box-shadow: 0 0 6px rgba(21, 101, 192, 0.4);
    }
    .top-bar form button {
      padding: 10px 15px;
      border: none;
      background: #5747b1ff;
      color: white;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
    }
    .top-bar form button:hover {
      background: #5747b1ff;
    }
    .top-bar a {
      background: #5747b1ff;
      color: white;
      padding: 10px 18px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 14px;
      transition: 0.3s;
    }
    .top-bar a:hover {
      background: #6540ccff;
      transform: scale(1.05);
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
      border-radius: 10px;
      overflow: hidden;
    }
    table th, table td {
      padding: 12px;
      text-align: center;
      font-size: 14px;
    }
    table th {
      background: #5346c4ff;
      color: white;
      font-size: 15px;
      text-transform: uppercase;
    }
    table tr:nth-child(even) {
      background: #f4f9ff;
    }
    table tr:nth-child(odd) {
      background: #ffffff;
    }
    table tr:hover {
      background: #e3f2fd;
      transition: 0.2s;
    }
    .btn-detail {
      background: #5346c4ff;
      color: white;
      padding: 6px 12px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 13px;
      transition: 0.3s;
    }
    .btn-detail:hover {
      background: #6540ccff;
    }
  </style>
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="container">
  <h2>👥 Data Pembeli</h2>

  <div class="top-bar">
    <!-- Form Search -->
    <form method="GET" action="">
      <input type="text" name="cari" placeholder="🔍 Cari pembeli..." value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>">
      <button type="submit">Cari</button>
    </form>

    <!-- Tombol Tambah -->
    <a href="tambah_pembeli.php">+ Tambah Pembeli</a>
  </div>

  <?php
  if (isset($_GET['cari']) && $_GET['cari'] != '') {
      $cari = $_GET['cari'];
      $pembeli = tampil("SELECT * FROM pembeli WHERE nama_pembeli LIKE '%$cari%' OR alamat LIKE '%$cari%' OR no_hp LIKE '%$cari%'");
  } else {
      $pembeli = tampil("SELECT * FROM pembeli");
  }
  ?>

  <table>
    <tr>
      <th>ID</th>
      <th>Nama Pembeli</th>
      <th>Alamat</th>
      <th>No HP</th>
      <th>Aksi</th>
    </tr>
    <?php if(count($pembeli) > 0): ?>
      <?php foreach ($pembeli as $row): ?>
      <tr>
        <td><?= $row['id_pembeli']; ?></td>
        <td><?= $row['nama_pembeli']; ?></td>
        <td><?= $row['alamat']; ?></td>
        <td><?= $row['no_hp']; ?></td>
        <td>
          <a href="detail_pembeli.php?id=<?= $row['id_pembeli']; ?>" class="btn-detail">Detail</a>
        </td>
      </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="5">❌ Tidak ada data pembeli</td>
      </tr>
    <?php endif; ?>
  </table>
</div>

</body>
</html>