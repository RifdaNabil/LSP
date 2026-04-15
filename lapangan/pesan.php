<?php
session_start();

//Ambil data dari Index
$judul  = $_GET['judul'];
$harga  = $_GET['harga'];
$gambar = $_GET['gambar'];

// HARGA
$biayaAdmin   = 5000;
$hargaSore = 25000;
$hargaMalam = 50000;

//Input Form
$nama=$_POST['nama'] ?? "";
$durasi=$_POST['durasi'] ?? "";
$tanggal=$_POST['tanggal'] ?? "";
//Inisialisasi Jam Inputan
$jamInt = 0;

//Inisialisasi
$tambahan=0;
$hargaAwal=$harga;
$hitungTotal=0;

//Proses
if ($_SERVER['REQUEST_METHOD']==='POST') {
    //Ambil data Jam dari Tanggal
    if ($tanggal) {
    $jamInt = (int) date('H', strtotime($tanggal));
        //Tambah biaya berdasarkan jam sewa
        if ($jamInt >= 16 && $jamInt < 19) {
            $tambahan=$hargaSore;
        } elseif ($jamInt >= 19 || $jamInt < 1) {
            $tambahan=$hargaMalam;
        }
    }

        $hitungTotal=($hargaAwal*$durasi)+ $tambahan + $biayaAdmin;

    if (isset($_POST['pesan'])) {
        //data jam buat tampil
        $tanggalTampil = date('d-m-Y | H:i', strtotime($tanggal));

        // Simpan ke riwayat (SESSION)
        $_SESSION['riwayat'][] = [
            'judul'   => $judul,
            'nama'    => $nama,
            'durasi'  => $durasi,
            'tanggal' => $tanggalTampil,
            'total'   => $hitungTotal
        ];

        echo "
        <script>
        alert(
            '$judul Berhasil Dipesan!\\n\\n' +
            'Nama Pemesan: $nama\\n' +
            'Durasi Sewa: $durasi Jam\\n' +
            'Tanggal & Jam: $tanggalTampil\\n' +
            'Biaya Admin: Rp ".number_format($biayaAdmin)."\\n' +
            'Tambahan Biaya: Rp ".number_format($tambahan)."\\n' +
            'Total Harga: Rp ".number_format($hitungTotal)."'
        );
        window.location.href = 'index.php';
        </script>";
        exit;

    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan - Citra Sport</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <!--Navbar-->
    <nav class="navbar bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <h3>Citra Sport</h3>
        </a>
    </div>
    </nav>

    <section class= "container mt-5">
        <div class="card">
        <div class="card-header text-center bg-success text-white">
            <h5>Form Pemesanan - Citra Sport</h5>
        </div>
            <!-- INFO LAPANGAN -->
            <div class="mb-3 text-center">
                <img src="img/<?= $gambar ?>" width="650px" alt="<?= $judul ?>">
                <h2><?= $judul ?></h2>
                <h3><?= $harga ? 'Rp '.number_format($harga) : '' ?></h3>
            </div>
        <div class="card-body">
       <form method="POST">
            <!--Nama-->
            <div class="mb-3">
                <label class="form-label">Nama Pemesan</label>
                <input type="text"class="form-control" value="<?= $nama ?>" name="nama">
            </div>
            <!--Durasi-->
            <div class="mb-3">
                <label class="form-label">Durasi Sewa (Jam)</label>
                <input type="number"class="form-control" value="<?= $durasi ?>" name="durasi">
            </div>
            <!--Tanggal-->
            <div class="mb-3">
                <label class="form-label">Tanggal dan Jam Sewa</label>
                <input type="datetime-local"class="form-control" value="<?= $tanggal ?>" name="tanggal">
            </div>
            <!--Harga Awal-->
            <div class="mb-3">
                <label class="form-label">Harga Awal</label>
                <input type="text"class="form-control" value="<?= $hargaAwal ? 'Rp '.number_format($hargaAwal) : '' ?>" readonly>
            </div>
            <button class="btn btn-primary mb-3" name="hitung">Hitung Total Bayar</button>
            <!--Total Bayar-->
            <div class="mb-3">
                <label class="form-label">Total Harga</label>
                <input type="text" class="form-control" value="<?= $hitungTotal ? 'Rp '.number_format($hitungTotal) : '' ?>" readonly>
            </div>
            <button class="btn btn-success" name="pesan">Pesan</button>
        </form>
        </div>
        </div>
    </section>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>