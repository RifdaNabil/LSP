<?php
$hasil="";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];

    if (isset($_POST['tambah'])) {
        $hasil = "Hasil Penjumlahan: " . ($angka1 + $angka2);

    } elseif (isset($_POST['kurang'])) {
        $hasil = "Hasil Pengurangan: " . ($angka1 - $angka2);

    } elseif (isset($_POST['kali'])) {
        $hasil = "Hasil Perkalian: " . ($angka1 * $angka2);

    } elseif (isset($_POST['bagi'])) {
        if ($angka2 != 0) {
            $hasil = "Hasil Pembagian: " . ($angka1 / $angka2);
        } else {
            $hasil = "Error: Pembagian dengan nol tidak diperbolehkan.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Sederhana</title>
</head>
<body>

<h2>Kalkulator Sederhana</h2>

<form method="POST">
    <label>Masukkan Angka 1:</label><br>
    <input type="number" name="angka1" required><br><br>

    <label>Masukkan Angka 2:</label><br>
    <input type="number" name="angka2" required><br><br>

    <button type="submit" name="tambah">Tambah</button>
    <button type="submit" name="kurang">Kurang</button>
    <button type="submit" name="kali">Kali</button>
    <button type="submit" name="bagi">Bagi</button>
</form>

<?php if ($hasil !== ""): ?>
    <p><strong><?= $hasil; ?></strong></p>
<?php endif; ?>

</body>
</html>
