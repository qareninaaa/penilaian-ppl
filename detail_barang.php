<?php
require '../functions.php';


if (!isset($_GET['id'])) {
    echo "
        <script>
            alert('Barang tidak ditemukan!');
            document.location.href = 'barang.php';
        </script>
    ";
    exit;
}

$id = $_GET['id'];


$barang = tampil("SELECT * FROM barang WHERE id_barang = $id");

if (!$barang) {
    echo "
        <script>
            alert('Barang tidak ditemukan di database!');
            document.location.href = 'barang.php';
        </script>
    ";
    exit;
}

$barang = $barang[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Barang</title>
  <style>
    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #ecf0f1;
      margin: 0;
      padding: 0;
    }
    .container {
      width: 600px;
      margin: 50px auto;
      background: white;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #2c3e50;
    }
    .detail {
      display: flex;
      gap: 20px;
      align-items: flex-start;
    }
    .detail img {
      width: 200px;
      height: 200px;
      object-fit: cover;
      border-radius: 10px;
      border: 1px solid #ccc;
    }
    .info {
      flex: 1;
    }
    .info p {
      margin: 10px 0;
      font-size: 15px;
      color: #2c3e50;
    }
    .info span {
      font-weight: bold;
      color: #7d66e2ff;
    }
    .actions {
      margin-top: 25px;
      display: flex;
      justify-content: space-between;
    }
    .btn {
      padding: 10px 16px;
      text-decoration: none;
      border-radius: 8px;
      font-size: 14px;
      transition: 0.3s;
    }
    .btn-edit {
      background: #2980b9;
      color: white;
    }
    .btn-edit:hover {
      background: #1f6391;
    }
    .btn-delete {
      background: #e74c3c;
      color: white;
    }
    .btn-delete:hover {
      background: #c0392b;
    }
    .btn-back {
      background: #6540ccff;
      color: white;
      margin-top: 20px;
      display: inline-block;
    }
    .btn-back:hover {
      background: #6540ccff;
    }
  </style>
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="container">
  <h2>Detail Barang</h2>
  <div class="detail">
    <img src="../img/<?= $barang['gambar']; ?>" alt="<?= $barang['nama_barang']; ?>">
    <div class="info">
      <p><span>ID Barang:</span> <?= $barang['id_barang']; ?></p>
      <p><span>Nama Barang:</span> <?= $barang['nama_barang']; ?></p>
      <p><span>Stok:</span> <?= $barang['stok']; ?></p>
      <p><span>Harga:</span> Rp <?= number_format($barang['harga'], 0, ',', '.'); ?></p>
    </div>
  </div>

  <div class="actions">
    <a href="edit.php?id=<?= $barang['id_barang']; ?>" class="btn btn-edit">✏️ Edit</a>
    <a href="hapus.php?id=<?= $barang['id_barang']; ?>" class="btn btn-delete" onclick="return confirm('Yakin ingin menghapus barang ini?')">🗑️ Hapus</a>
  </div>

  <a href="barang.php" class="btn btn-back">← Kembali</a>
</div>

</body>
</html>