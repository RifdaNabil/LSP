<?php
$dataLapangan= [
    ["Lapangan Mini Soccer",350000,"soccer.jpg"],
    ["Lapangan Padel",160000,"padel.jpg"],
    ["Lapangan Tenis",200000,"tenis.jpg"]
];

?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Citra Sport</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

     <style>
        .card-img-top{
            height: 300px;
            object-fit: cover;
        }
    </style>

  </head>
  <body>
    <!--Navbar-->
    <nav class="navbar bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <h3>Citra Sport</h3>
        </a>
        <a href="riwayat.php" class="btn btn-outline-success">Riwayat Pemesanan</a>
    </div>
    </nav>
    <!--Hero-->
    <section class="hero text-center py-5">
    <div class="container">
      <h1 class="fw-bold">CITRA SPORT</h1>
      <h3 class="text-muted">Booking Lapangan Jadi Lebih Mudah</h3>
    </div>
    </section>
    <!--Daftar Lapangan-->
    <section id="lapangan" class="container my-5">
      <h3 class="text-center mb-4">Daftar Lapangan</h3>
      <div class="row g-4">
        <?php foreach ($dataLapangan as $lapangan) { ?>
          <div class="col-md-4">
            <div class="card h-100 text-center shadow-sm">
              <img src="img/<?= $lapangan[2] ?>" class="card-img-top" alt="<?= $lapangan[0] ?>">
              <div class="card-body">
                <h3><?= $lapangan[0] ?></h3>
                <h5>Rp <?= number_format($lapangan[1],0,',','.') ?></h5>
                <a href="pesan.php?judul=<?= $lapangan[0]?>&harga=<?= $lapangan[1] ?>&gambar=<?= urlencode($lapangan[2]) ?>"class="btn btn-primary">Booking</a>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>
    </section>
    <!--Footer-->
    <footer class="bg-white text-center py-3 border-top">
      <small class="text-muted">©CitraSPort-2026</small>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>