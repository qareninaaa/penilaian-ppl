<?php
require '../functions.php';

// cek tombol submit
if (isset($_POST["submit"])) {
    if (tambahBarang($_POST)) {
        echo "
            <script>
                alert('✅ Data barang berhasil ditambahkan!');
                document.location.href = 'barang.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('❌ Data barang gagal ditambahkan!');
                document.location.href = 'barang.php';
            </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Barang</title>
  <style>
    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #eaf3fc;
      margin: 0;
      padding: 0;
      color: #2c3e50;
    }
    .container {
      width: 420px;
      margin: 60px auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #5346c4ff;
      font-size: 22px;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 18px;
    }
    label {
      font-size: 14px;
      font-weight: 600;
      color: #2c3e50;
      margin-bottom: 6px;
      display: block;
    }
    input {
      padding: 10px 12px;
      border: 1px solid #5047caff;
      border-radius: 8px;
      font-size: 14px;
      transition: 0.3s;
      width: 100%;
    }
    input:focus {
      border-color: #5747b1ff;
      outline: none;
      box-shadow: 0 0 6px rgba(21, 101, 192, 0.4);
    }
    button {
      padding: 12px;
      background: #5747b1ff;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 15px;
      font-weight: bold;
      transition: 0.3s;
    }
    button:hover {
      background: #5747b1ff;
      transform: scale(1.03);
    }
    .back {
      display: block;
      text-align: center;
      margin-top: 18px;
      text-decoration: none;
      color: #6540ccff;
      font-weight: 600;
      transition: 0.3s;
    }
    .back:hover {
      color: #5346c4ff;
      text-decoration: underline;
    }
  </style>
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="container">
  <h2>➕ Tambah Barang</h2>
  <form action="" method="POST">
    <div>
      <label for="nama_barang">Nama Barang</label>
      <input type="text" name="nama_barang" id="nama_barang" required>
    </div>
    <div>
      <label for="stok">Stok</label>
      <input type="number" name="stok" id="stok" required>
    </div>
    <div>
      <label for="harga">Harga</label>
      <input type="number" name="harga" id="harga" required>
    </div>
    <div>
      <label for="gambar">Gambar (nama file)</label>
      <input type="text" name="gambar" id="gambar" placeholder="contoh: kopi.jpg">
    </div>
    <button type="submit" name="submit">Tambah Barang</button>
  </form>
  <a href="barang.php" class="back">← Kembali ke Data Barang</a>
</div>

</body>
</html>