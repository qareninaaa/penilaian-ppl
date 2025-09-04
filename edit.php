<?php
require '../functions.php';

if (!isset($_GET['id'])) {
    header("Location: barang.php");
    exit;
}

$id = (int)$_GET['id'];
$barang = tampil("SELECT * FROM barang WHERE id_barang = $id");

if (!$barang) {
    echo "<script>alert('Barang tidak ditemukan'); window.location='barang.php';</script>";
    exit;
}

$data = $barang[0];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = $_POST['nama_barang'];
    $stok  = $_POST['stok'];
    $harga = $_POST['harga'];

    if ($_FILES['gambar']['name'] != "") {
        $namaFile = $_FILES['gambar']['name'];
        $tmpName  = $_FILES['gambar']['tmp_name'];
        $path     = "../img/" . $namaFile;

        move_uploaded_file($tmpName, $path);

        $query = "UPDATE barang 
                  SET nama_barang='$nama', stok='$stok', harga='$harga', gambar='$namaFile' 
                  WHERE id_barang=$id";
    } else {
        $query = "UPDATE barang 
                  SET nama_barang='$nama', stok='$stok', harga='$harga' 
                  WHERE id_barang=$id";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Barang berhasil diperbarui'); window.location='barang.php';</script>";
    } else {
        echo "<script>alert('Gagal update barang');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Barang</title>
  <style>
  body {
  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
  background: linear-gradient(135deg, #e1bee7, #ce93d8); /* ungu muda */
  margin: 0;
  padding: 0;
  color: #4a148c; /* ungu tua */
}
.container {
  width: 70%;
  margin: 40px auto;
  background: white;
  padding: 30px;
  border-radius: 14px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}
h2 {
  text-align: center;
  margin-bottom: 25px;
  color: #6a1b9a; /* judul ungu */
  font-size: 26px;
}
form {
  display: flex;
  flex-direction: column;
  gap: 18px;
}
label {
  font-weight: 600;
  color: #6a1b9a;
}
input {
  padding: 10px;
  border: 1px solid #ba68c8;
  border-radius: 8px;
  font-size: 14px;
}
input:focus {
  outline: none;
  border-color: #8e24aa;
  box-shadow: 0 0 6px rgba(142, 36, 170, 0.4);
}
.form-group {
  display: flex;
  flex-direction: column;
}
.btn {
  padding: 12px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
  color: white;
  transition: 0.3s;
}
.btn-save {
  background: #5346c4ff;
}
.btn-save:hover {
  background: #6540ccff;
  transform: scale(1.05);
}
.btn-back {
  background: #9e9e9e;
  text-decoration: none;
  text-align: center;
  display: inline-block;
}
.btn-back:hover {
  background: #616161;
}
img.preview {
  margin-top: 10px;
  width: 120px;
  height: 120px;
  object-fit: cover;
  border-radius: 10px;
  border: 2px solid #ba68c8;
}

  </style>
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="container">
  <h2>✏️ Edit Barang</h2>
  <form method="POST" enctype="multipart/form-data">
    <div class="form-group">
      <label>Nama Barang</label>
      <input type="text" name="nama_barang" value="<?= $data['nama_barang']; ?>" required>
    </div>

    <div class="form-group">
      <label>Stok</label>
      <input type="number" name="stok" value="<?= $data['stok']; ?>" required>
    </div>

    <div class="form-group">
      <label>Harga</label>
      <input type="number" name="harga" value="<?= $data['harga']; ?>" required>
    </div>

    <div class="form-group">
      <label>Gambar</label>
      <input type="file" name="gambar" accept="image/*">
      <img src="../img/<?= $data['gambar']; ?>" alt="Preview" class="preview">
    </div>

    <button type="submit" class="btn btn-save">💾 Simpan Perubahan</button>
    <a href="barang.php" class="btn btn-back">⬅ Kembali</a>
  </form>
</div>

</body>
</html>