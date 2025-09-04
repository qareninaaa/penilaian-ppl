<!-- navbar.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #a699f5ff;
      color: #2c3e50;
    }

    /* Navbar utama */
    .navbar {
      background: linear-gradient(90deg, #653ed3ff, #7e67e4ff);
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    /* Logo */
    .navbar .logo {
      color: #fff;
      font-size: 22px;
      font-weight: bold;
      letter-spacing: 1px;
    }

    /* Menu */
    .navbar ul {
      list-style: none;
      display: flex;
      gap: 25px;
      margin: 0;
      padding: 0;
    }

    .navbar ul li a {
      color: #f1f1f1;
      text-decoration: none;
      font-weight: 600;
      padding: 8px 14px;
      border-radius: 6px;
      transition: 0.3s;
    }

    .navbar ul li a:hover {
      background: #5e4ee7ff;
      color: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
      transform: scale(1.05);
    }

    /* Responsive */
    @media (max-width: 768px) {
      .navbar {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }

      .navbar ul {
        flex-direction: column;
        width: 100%;
        gap: 12px;
      }

      .navbar ul li a {
        display: block;
        width: 100%;
      }
    }
  </style>
</head>
<body>

<div class="navbar">
  <div class="logo">Qarenina</div>
  <ul>
    <li><a href="../home/home.php">Home</a></li>
    <li><a href="../barang/barang.php">Barang</a></li>
    <li><a href="../pembeli/pembeli.php">Pembeli</a></li>
    <li><a href="../penjualan/penjualan.php">Penjualan</a></li>
  </ul>
</div>

</body>
</html>