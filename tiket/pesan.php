<?php
$id = $_GET['indexarray'];

$rentals = [
    ["Fortuner", 1000000, "fortuner.jpg"],
    ["Creta", 900000, "creta.jpg"],
    ["CRV", 700000, "crv.jpg"]
];

$pilih_mobil = $_POST['car'] ?? $rentals[$id][0];
$pilih_harga = array_column($rentals, 1, 0)[$pilih_mobil];
$supir = isset($_POST['supir']);
$durasi = $_POST['durasi'] ?? '';
$total_bayar = 0;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!is_numeric($durasi)) { $errors[] = "Durasi harus berupa angka"; }
    if (!is_numeric($_POST['identitas'])) { $errors[] = "Identitas harus berupa angka"; }
    if (strlen($_POST['identitas']) !== 16) { $errors[] = "Nomor Identitas harus 16 digit angka."; }

    if (empty($errors)) {
        $total_harga_mobil = $pilih_harga * $durasi;
        $diskon = ($durasi >= 3) ? 0.1 * $total_harga_mobil : 0;
        $biaya_supir = $supir ? 100000 * $durasi : 0;
        $total_bayar = $total_harga_mobil - $diskon + $biaya_supir;
    }

    if (isset($_POST['simpan'])) {
        $diskon = ($durasi >= 3) ? 0.1 * $total_harga_mobil : 0;
        $check = $supir == "checked" ? 'Ya' : 'Tidak';
        $nama = $_POST['nama'];
        $identitas = $_POST['identitas'];
        $gender = $_POST['gender'];
        $detail_pesanan = "Pesanan Berhasil!\n\n"
            . "Nama: $nama\n"
            . "Nomor Identitas: $identitas\n"
            . "Jenis Kelamin: $gender\n"
            . "Jenis Mobil: $pilihmobil \n"
            . "Supir: $check\n" 
            . "Durasi:$durasi \n"
            . "Diskon: $diskon  \n"
            . "Total Bayar: Rp " . number_format($total_bayar, 0, ',', '.');

        echo "<script>
            alert(`$detail_pesanan`);
            window.location.href = 'index.php';
        </script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Pemesanan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container mt-5">
    <div class="card">
      <div class="card-header bg-primary text-white text-center">
        <h5>Form Pemesanan</h5>
      </div>
      <div class="card-body">
        <?php if ($errors) { ?>
        <div class="alert alert-danger">
          <ul>
            <?php foreach ($errors as $error) { ?>
              <li><?= $error ?></li>
            <?php } ?>
          </ul>
        </div>
        <?php } ?>

        <form method="POST">
          <input type="text" class="form-control mb-3" name="nama"
            placeholder="Nama Pemesan" value="<?= $_POST['nama'] ?? '' ?>" required>

          <label class="form-label">Jenis Kelamin</label><br>
          <input class="form-check-input" type="radio" name="gender" value="Laki-laki"
            <?= ($_POST['gender'] ?? '') === 'Laki-laki' ? 'checked' : '' ?>> Laki-laki
          <input class="form-check-input ms-3" type="radio" name="gender" value="Perempuan"
            <?= ($_POST['gender'] ?? '') === 'Perempuan' ? 'checked' : '' ?>> Perempuan

          <input type="text" class="form-control mb-3" name="identitas"
            placeholder="Nomor Identitas (16 digit)"
            value="<?= $_POST['identitas'] ?? '' ?>" required>

          <!-- Select Mobil -->
          <select class="form-select mb-3" name="car" onchange="this.form.submit()">
            <?php foreach ($rentals as $indexarray => $nilai) { ?>
            <option value="<?= $nilai[0] ?>" <?= ($nilai[0] === $pilih_mobil) ? 'selected' : '' ?>>
              <?= $nilai[0] ?>
            </option>
            <?php } ?>
          </select>

          <input type="text" class="form-control mb-3" name="harga"
            value="<?= number_format($pilih_harga, 0, ',', '.') ?>" readonly>

          <input type="date" class="form-control mb-3" name="tanggal"
            value="<?= $_POST['tanggal'] ?? '' ?>" required>

          <input type="number" class="form-control mb-3" name="durasi"
            placeholder="Durasi Sewa (hari)" value="<?= $durasi ?>" required>

          <!-- Checkbox supir (dibuat 1x aja) -->
          <div class="mb-3">
            <input class="form-check-input" type="checkbox" name="supir"
              <?= $supir ? 'checked' : '' ?>>
            Termasuk Supir (Rp 100.000/hari)
          </div>

          <input type="text" class="form-control mb-3" id="total"
            value="<?= $total_bayar ? number_format($total_bayar, 0, ',', '.') : '' ?>"
            placeholder="Total Bayar" readonly>

          <button type="submit" class="btn btn-primary">Hitung Total</button>
          <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
          <button type="reset" class="btn btn-danger">Cancel</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
