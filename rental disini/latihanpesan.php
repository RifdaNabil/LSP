<?php
$id = $_GET['mobil'] ?? 0;

$rentals = [
    ["Fortuner", 800000, "fortuner.jpg"],
    ["Creta", 900000, "creta.jpg"],
    ["CRV", 700000, "crv.jpg"]
];

$pilih_mobil = $_POST['car'] ?? $rentals[$id][0];
$pilih_harga = array_column($rentals,1,0)[$pilih_mobil];
$durasi = $_POST['durasi'] ?? '';
$supir = isset($_POST['supir']);
$total_bayar = 0;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['hitung']) || isset($_POST['simpan'])) {
        if (!is_numeric($durasi)) $errors[] = "Durasi harus angka.";
        if (!is_numeric($_POST['identitas']) || strlen($_POST['identitas']) != 16) {
            $errors[] = "Isian salah.. Nomor Identitas harus 16 digit angka.";
        }
        if (empty($_POST['nama'])) $errors[] = "Nama Pemesan harus diisi.";
        if (empty($_POST['gender'])) $errors[] = "Jenis Kelamin harus dipilih.";
        if (empty($_POST['tanggal'])) $errors[] = "Tanggal Pesan harus diisi.";
    }

    if (isset($_POST['hitung']) && !$errors) {
        $total_harga = $pilih_harga * $durasi;
        $diskon = ($durasi >= 3) ? 0.1 * $total_harga : 0;
        $biaya_supir = $supir ? 100000 * $durasi : 0;
        $total_bayar = $total_harga - $diskon + $biaya_supir;
    }

    if (isset($_POST['simpan']) && !$errors) {
        $total_harga = $pilih_harga * $durasi;
        $diskon = ($durasi >= 3) ? 0.1 * $total_harga : 0;
        $check = $supir ? 'Ya' : 'Tidak';
        $biaya_supir = $supir ? 100000 * $durasi : 0;
        $total_bayar = $total_harga - $diskon + $biaya_supir;
        

        $detail = "Pesanan Berhasil!\n\n";
        $detail .= "Nama: {$_POST['nama']}\n";
        $detail .= "Identitas: {$_POST['identitas']}\n";
        $detail .= "Jenis Kelamin: {$_POST['gender']}\n";
        $detail .= "Mobil: $pilih_mobil\n";
        $detail .= "Supir: $check\n";
        $detail .= "Tanggal Pesan: {$_POST['tanggal']}\n";
        $detail .= "Durasi: $durasi hari\n";
        $detail .= "Diskon: Rp " . number_format($diskon,0,',','.') . "\n";
        $detail .= "Total Bayar: Rp " . number_format($total_bayar,0,',','.');
        
        echo "<script>
            alert(`$detail`);
            window.location.href='latihanlanding.php';
        </script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Form Pemesanan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container my-5">
  <div class="card shadow-sm">
    <div class="card-header bg-success text-white text-center">
      <h5>Form Pemesanan</h5>
    </div>
    <div class="card-body">

      <?php if ($errors) { ?>
      <div class="alert alert-danger">
        <ul>
          <?php foreach ($errors as $err) echo "<li>$err</li>"; ?>
        </ul>
      </div>
      <?php } ?>

      <form method="POST">
        <label>Nama Lengkap</label><br>
        <input type="text" name="nama" class="form-control mb-3" placeholder="Masukkan Nama Pemesan"
          value="<?= $_POST['nama'] ?? '' ?>" required>

        <label>Jenis Kelamin</label><br>
        <input type="radio" name="gender" value="Laki-laki" <?= ($_POST['gender'] ?? '') === 'Laki-laki' ? 'checked' : '' ?>> Laki-laki
        <input type="radio" name="gender" value="Perempuan" <?= ($_POST['gender'] ?? '') === 'Perempuan' ? 'checked' : '' ?>> Perempuan <br><br>

        <label>NIK</label><br>
        <input type="text" name="identitas" class="form-control mb-3 mt-2" 
          placeholder="Masukkan Nomor Identitas (16 digit)" value="<?= $_POST['identitas'] ?? '' ?>" required>

        <label>Pilih Mobil</label><br>
        <select name="car" class="form-select mb-3">
          <?php foreach ($rentals as $i=>$m) { ?>
            <option value="<?= $m[0] ?>" 
              <?= $m[0]==$pilih_mobil?'selected':'' ?>><?= $m[0] ?>
            </option>
          <?php } ?>
        </select>

        <label>Tanggal Pesan</label><br>
        <input type="date" name="tanggal" class="form-control mb-3" value="<?= $_POST['tanggal'] ?? '' ?>" required>

        <label>Durasi Sewa (hari)</label><br>
        <input type="number" name="durasi" class="form-control mb-3" placeholder="Durasi (hari)"
          value="<?= $durasi ?>" required>

        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" name="supir" <?= $supir?'checked':'' ?>>
          Termasuk Supir (Rp 100.000/hari)
        </div>

        <input type="text" class="form-control mb-3" value="<?= $total_bayar?number_format($total_bayar,0,',','.') : '' ?>" 
          placeholder="Total Bayar" readonly>

        <div class="d-flex gap-2">
          <button type="submit" name="hitung" class="btn btn-success">Hitung Total</button>
          <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
          <button type="reset" class="btn btn-danger">Batal</button>
        </div>
      </form>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>