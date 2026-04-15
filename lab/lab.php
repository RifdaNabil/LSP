<?php
// Function mengambil data dari JSON
function readData()
{
    // nama file JSON yang akan diambil
    $file = "lab.json";

    // cek apakah file ada, kalau belum buat array kosong
    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }

    // ambil isi file JSON lalu ubah dari object {} ke array []
    return json_decode(file_get_contents($file), true);
}

// Function untuk menyimpan data ke JSON
function saveData($data)
{
    // simpan data ke JSON dengan format yang rapi
    file_put_contents("lab.json", json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

// ambil data JSON untuk ditampilkan di halaman
$data = readData();


// cek apakah tombol simpan ditekan
if (isset($_POST['simpan'])) {
    // ambil semua nilai dalam inputan
    $nama = $_POST["barang"];
    $foto = $_POST["url"];
    $jumlah = $_POST["jumlah"];
    $kategori = $_POST["kategori"];

    // tambah data ke dalam array
    $data[] = [
        "barang" => $nama,
        "foto" => $foto,
        "jumlah" => $jumlah,
        "kategori" => $kategori
    ];

    // simpan data ke JSON
    saveData($data);
    // refresh halaman setelah simpan
    header("Location: lab.php");
    exit;
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lab Inventory Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="card mb-4">
        <div class="card-body">

            <!-- HEADER -->
            <h2 class="fw-bold text-center mb-4">Lab Inventory Manager</h2>

            <!-- FORM -->
            <form action ="" method="POST">

                <!-- INPUT NAMA BARANG -->
                <div class="mb-3">
                    <input type="text" class="form-control" name="barang" placeholder="Masukkan Nama Barang">
                </div>

                <!-- INPUT LINK FOTO -->
                <div class="mb-3">
                    <input type="text" class="form-control" name="url" placeholder="Link Foto JPG (piscum.photos)">
                </div>

                <!-- INPUT JUMLAH BARANG -->
                <div class="mb-3">
                    <input type="number" class="form-control" name="jumlah" placeholder="Masukkan Jumlah Barang">
                </div>

                <!-- KATEGORI -->
                <div class="mb-3">
                    <select class="form-select mb-2" name="kategori" required>
                        <option value="" disabled selected>--Kategori--</option>
                        <option value="Alat Praktikum">Alat Praktikum</option>
                        <option value="Komputer">Komputer</option>
                        <option value="Jaringan">Jaringan</option>
                        <option value="Elektronik">Elektronik</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <!-- SUBMIT -->
                <div class="mb-3">
                    <button type="sumbit" class="btn btn-success w-100" name="simpan">
                        Simpan ke Stok
                    </button>
                </div>

            </form>
        </div>

            <!-- FILTER -->
            <div class="mb-3 text-center">
                <button class="btn btn-primary filter-btn" data-filter="Semua">Semua</button>
                <button class="btn btn-primary filter-btn" data-filter="Alat Praktikum">Alat Praktikum</button>
                <button class="btn btn-primary filter-btn" data-filter="Komputer">Komputer</button>
                <button class="btn btn-primary filter-btn" data-filter="Jaringan">Jaringan</button>
                <button class="btn btn-primary filter-btn" data-filter="Elektronik">Elektronik</button>
                <button class="btn btn-primary filter-btn" data-filter="Lainnya">Lainnya</button>
            </div>

            <!-- DISPLAY -->
            <div class="card mb-3 p-4">
                <div class="row">

                    <!-- perulangan data -->
                    <?php foreach ($data as $item) : ?>

                        <div class="card-item col-md-4 mb-3" data-kategori="<?= $item['kategori'] ?>">

                            <div class="card h-100">

                                <!-- foto -->
                                <img src="<?= $item['foto'] ?>" class="card-img-top" style="height: 200px; object-fit:cover">

                                <div class="card-body text-center">

                                    <!-- nama barang -->
                                    <h5 class="card-title"><?= $item['barang'] ?></h5>

                                    <!-- kategori barang-->
                                    <h6 class="text-muted"><?= $item['kategori'] ?></h6>

                                    <!-- jumlah barang -->
                                    <p>Jumlah : <?= $item['jumlah'] ?></h6>

                                    <!-- tombol hapus -->
                                    <button type="reset" class="btn btn-danger w-100">Hapus</button>
                                    
                                </div>
                                
                            </div>
                        </div>

                    <?php endforeach; ?>

                </div>
            </div>
    </div>

    <!-- JS -->
    <script>
        // TOMBOL FILTER
            // ambil semua tombol filter
            document.querySelectorAll(".filter-btn").forEach(btn => {
                // ketika tombol di klik
                btn.addEventListener("click", function() {
                    // ambil nilai filter
                    let filter = this.dataset.filter;
                    // ambil semua card
                    document.querySelectorAll(".card-item").forEach(card => {
                        // tampilkan semua atau sesuai filter
                        if (filter === "Semua" || card.dataset.kategori === filter) {
                            card.style.display = "block";
                        } else {
                            card.style.display = "none";
                        }
                    });
                });
            });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>