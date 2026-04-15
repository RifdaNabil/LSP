<?php
$travel = [
  "Paket A" => 60000,
  "Paket B" => 70000,
  "Paket C" => 80000
];

$notransaksi = $_POST['notransaksi'] ?? '';
$nama        = $_POST['nama'] ?? '';
$tanggal     = date('d-m-Y');

$pilihpaket   = $_POST['pilihpaket'] ?? '';
$jumlahpaket  = $_POST['jumlahpaket'] ?? 0;
$tambahan     = $_POST['tambahan'] ?? 0;
$pembayaran   = $_POST['pembayaran'] ?? 0;

$hargapaket   = $travel[$pilihpaket] ?? 0;
$totalharga   = 0;
$kembalian    = 0;
$simpan       = false;

function rupiah($angka){
  return "Rp " . number_format($angka, 0, ',', '.');
}

/* HITUNG TOTAL */
if (isset($_POST['hitungtotal']) || isset($_POST['hitung-kembalian']) || isset($_POST['simpan'])) {
  $totalharga = ($hargapaket * $jumlahpaket) + $tambahan;
}

/* HITUNG KEMBALIAN */
if (isset($_POST['hitung-kembalian']) || isset($_POST['simpan'])) {
  $kembalian = $pembayaran - $totalharga;
}

/* SIMPAN */
if (isset($_POST['simpan'])) {
  $simpan = true;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Transaksi Paket</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

  <div class="card p-4 mb-4">
    <h3 class="mb-4">Transaksi Paket Layanan</h3>

    <form method="POST">

      <div class="mb-3">
        <label>Nama Pemesan</label>
        <input type="text" name="nama" class="form-control"
               value="<?= htmlspecialchars($nama) ?>" required>
      </div>

      <div class="mb-3">
        <label>Pilih Paket</label>
        <select name="pilihpaket" class="form-select" onchange="this.form.submit()">
          <option value="">-- Pilih --</option>
          <?php foreach($travel as $nama_paket => $harga): ?>
            <option value="<?= $nama_paket ?>" <?= ($pilihpaket == $nama_paket) ? 'selected' : '' ?>>
              <?= $nama_paket ?>
            </option>
          <?php endforeach ?>
        </select>
      </div>

      <div class="mb-3">
        <label>Harga Paket</label>
        <input type="text" class="form-control" value="<?= rupiah($hargapaket) ?>" readonly>
      </div>

      <div class="mb-3">
        <label>Jumlah Paket</label>
        <input type="number" name="jumlahpaket" class="form-control" value="<?= $jumlahpaket ?>">
      </div>

      <div class="mb-3">
        <label>Layanan Tambahan</label><br>
        <input type="radio" name="tambahan" value="0" <?= $tambahan == 0 ? 'checked' : '' ?>> Tidak Ada <br>
        <input type="radio" name="tambahan" value="5000" <?= $tambahan == 5000 ? 'checked' : '' ?>> Fotografer (+5.000) <br>
        <input type="radio" name="tambahan" value="10000" <?= $tambahan == 10000 ? 'checked' : '' ?>> Drone (+10.000)
      </div>

      <button name="hitungtotal" class="btn btn-primary w-100 mb-3">
        Hitung Total
      </button>

      <!-- RINGKASAN PEMESANAN -->
      <?php if ($totalharga > 0): ?>
      <div class="alert alert-info">
        <strong>Ringkasan Pemesanan</strong><br>
        Nama Pemesan : <?= $nama ?><br>
        Paket : <?= $pilihpaket ?><br>
        Jumlah : <?= $jumlahpaket ?><br>
        Total : <?= rupiah($totalharga) ?>
      </div>
      <?php endif; ?>

      <div class="mb-3">
        <label>Pembayaran</label>
        <input type="number" name="pembayaran" class="form-control" value="<?= $pembayaran ?>">
      </div>

      <button name="hitung-kembalian" class="btn btn-success w-100 mb-3">
        Hitung Kembalian
      </button>

      <div class="mb-3">
        <label>Kembalian</label>
        <input type="text" class="form-control" value="<?= rupiah($kembalian) ?>" readonly>
      </div>

      <button name="simpan" class="btn btn-danger w-100">
        Simpan Transaksi
      </button>

    </form>
  </div>

  <!-- DETAIL SETELAH SIMPAN -->
  <?php if ($simpan): ?>
  <div class="card p-4">
    <h4 class="mb-3">Detail Pemesanan</h4>
    <table class="table table-bordered">
      <tr>
        <th>Nama Pemesan</th>
        <td><?= $nama ?></td>
      </tr>
      <tr>
        <th>Tanggal</th>
        <td><?= $tanggal ?></td>
      </tr>
      <tr>
        <th>Paket</th>
        <td><?= $pilihpaket ?></td>
      </tr>
      <tr>
        <th>Jumlah</th>
        <td><?= $jumlahpaket ?></td>
      </tr>
      <tr>
        <th>Total Harga</th>
        <td><?= rupiah($totalharga) ?></td>
      </tr>
      <tr>
        <th>Pembayaran</th>
        <td><?= rupiah($pembayaran) ?></td>
      </tr>
      <tr>
        <th>Kembalian</th>
        <td><?= rupiah($kembalian) ?></td>
      </tr>
    </table>
  </div>
  <?php endif; ?>

</div>

</body>
</html>