<?php
$rentals = [
    ["Fortuner", 800000, "fortuner.jpg"],
    ["Creta", 900000, "creta.jpg"],
    ["CRV", 700000, "crv.jpg"]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Rental Mobil</title>

<!-- Font Segoe UI -->
<link href="https://fonts.cdnfonts.com/css/segoe-ui-4" rel="stylesheet">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Custom CSS -->
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Rental Disini</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <div class="navbar-nav ms-auto">
        <a class="nav-link" href="#produk">Daftar Mobil</a>
        <a class="nav-link" href="#tentang">Tentang Kami</a>
        <a class="btn btn-success ms-3" href="latihanpesan.php">Pesan</a>
      </div>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero text-center py-5">
  <div class="container">
    <h1 class="fw-bold">Rental Mobil Mudah & Cepat</h1>
    <p class="text-muted">Siap jalan kapan pun Anda perlu</p>
    <a href="latihanpesan.php" class="btn btn-success mt-3">Pesan Sekarang</a>
  </div>
</section>

<!-- PRODUK -->
<section id="produk" class="container my-5">
  <h3 class="text-center mb-4">Jenis Mobil</h3>
  <div class="row g-4">
    <?php foreach ($rentals as $index => $mobil) { ?>
      <div class="col-md-4">
        <div class="card h-100 text-center shadow-sm">
          <img src="img/<?= $mobil[2] ?>" class="card-img-top" alt="<?= $mobil[0] ?>">
          <div class="card-body">
            <h5><?= $mobil[0] ?></h5>
            <p class="text-muted">Rp <?= number_format($mobil[1],0,',','.') ?> / hari</p>
            <a href="latihanpesan.php?mobil=<?= $index ?>" class="btn btn-success">Pesan</a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</section>

<!-- TENTANG KAMI -->
<section id="tentang" class="bg-light py-5">
  <div class="container text-center">
    <h3>Tentang Kami</h3>
    <p class="mt-3">Selamat datang di <strong>Rental Disini</strong>, penyedia layanan rental mobil yang aman dan nyaman.</p>
    <p>Kami berlokasi di <strong>Jalan Propinsi</strong> dan melayani penyewaan harian maupun mingguan.</p>
    <p>Kepuasan pelanggan adalah prioritas utama kami.</p>
    <hr>
    <h5>Hubungi Kami</h5>
    <p>📍 Alamat: Jalan Propinsi</p>
    <p>📞 Telepon: <a href="tel:+6282154975940">+62 821-5497-5940</a></p>
    <p>📧 Email: <a href="mailto:rentaldisini@gmail.com">rentaldisini@gmail.com</a></p>
  </div>
</section>

<!-- FOOTER -->
<footer class="text-center py-3 border-top">
  <small>&copy; 2026 Rental Disini</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
