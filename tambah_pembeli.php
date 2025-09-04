<?php
require '../functions.php';

if (isset($_POST['simpan'])) {
    if (tambahPembeli($_POST)) {
        echo "<script>
                alert('✅ Data pembeli berhasil ditambahkan!');
                window.location.href='pembeli.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Gagal menambahkan data!');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Pembeli</title>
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
      max-width: 500px;
      margin: 40px auto;
      background: white;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #5346c4ff;
      margin-bottom: 20px;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }
    input, textarea {
      padding: 12px;
      border: 1px solid #5747b1ff;
      border-radius: 8px;
      font-size: 14px;
      transition: 0.3s;
    }
    input:focus, textarea:focus {
      border-color: #5047caff;
      outline: none;
      box-shadow: 0 0 6px rgba(21, 101, 192, 0.4);
    }
    button {
      padding: 12px;
      border: none;
      background: #5747b1ff;
      color: white;
      border-radius: 8px;
      cursor: pointer;
      font-size: 15px;
      transition: 0.3s;
    }
    button:hover {
      background: #6540ccff;
    }
    .back {
      display: block;
      margin-top: 15px;
      text-align: center;
      text-decoration: none;
      color: #6540ccff;
      font-size: 14px;
    }
  </style>
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="container">
  <h2>➕ Tambah Pembeli</h2>
  <form method="POST" action="">
    <input type="text" name="nama_pembeli" placeholder="Nama Pembeli" required>
    <textarea name="alamat" placeholder="Alamat" required></textarea>
    <input type="text" name="no_hp" placeholder="No HP" required>
    <button type="submit" name="simpan">Simpan</button>
  </form>
  <a href="pembeli.php" class="back">⬅ Kembali ke Data Pembeli</a>
</div>

</body>
</html>