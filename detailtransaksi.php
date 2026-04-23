<?php
$status = "Menunggu Pembayaran";

if(isset($_GET['status'])){
  $status = $_GET['status'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Transaksi</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
  <div>KostKu</div>
  <div class="menu">
    <span>Riwayat</span>
    <span>Beranda</span>
    <span>Cari</span>
  </div>
</div>

<div class="container">

  <button class="back">← Kembali</button>

  <!-- Detail -->
  <div class="card">
    <div class="card-header">
      <h3>Detail Transaksi</h3>
      <span class="status"><?= $status ?></span>
    </div>
    <small>ID: INV-2722859214</small>
  </div>

  <!-- Properti -->
  <div class="card">
    <h4>Informasi Properti</h4>
    <div class="property">
      <img src="https://via.placeholder.com/100">
      <div>
        <h5>Kost Putra Dekat Kampus</h5>
        <p>Tanggal Masuk: 31 Agustus 2026</p>
        <p>Durasi: 1 bulan</p>
      </div>
    </div>
  </div>

  <!-- Pembayaran -->
  <div class="card">
    <h4>Informasi Pembayaran</h4>
    <p>Metode: E-Wallet</p>
    <p>Tanggal: 28 Februari 2026</p>
    <p>Harga: Rp 1.200.000</p>

    <form action="upload.php" method="POST" enctype="multipart/form-data">
      <input type="file" name="bukti" required>
      <button class="btn">Upload Bukti Pembayaran</button>
    </form>
  </div>

  <!-- Penyewa -->
  <div class="card">
    <h4>Informasi Penyewa</h4>
    <p>Nama: Kamu</p>
    <p>Email: kamu@email.com</p>
    <p>No HP: 08xxxx</p>
  </div>

</div>

</body>
</html>