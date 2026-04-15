<?php
// Function untuk mengambil data json
function readData()
{
    // nama file json yang mau diambil
    $file = "data.json";

    // cek apakah file json sudah ada
    // kalau belum buat file json dengan isi array kosong
    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }

    // ambil isi file json lalu ubah dari object ke array
    return json_decode(file_get_contents($file), true);
}

// Function untuk menyimpan data ke json
function saveData($data)
{
    // simpan data ke json dengan format yang rapi
    file_put_contents("data.json", json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

// ambil data dari json untuk ditampilkan di halaman
$data = readData();

// cek apakah tombol simpan sudah ditekan
if (isset($_POST["simpan"])) {
    // kalau sudah, ambil semua nilai di dalam input
    $obat = $_POST["obat"];
    $foto = $_POST["foto"];
    $kategori = $_POST["kategori"];
    $deskripsi = $_POST["deskripsi"];

    // tambahkan data baru ke dalam array
    $data[] = [
        "obat" => $obat,
        "foto" => $foto,
        "kategori" => $kategori,
        "deskripsi" => $deskripsi
    ];

    // simpan data baru ke json
    saveData($data);
    // refresh halaman setelah simpan data lalu kembali ke index.php
    header("Location: index.php");
    exit;
}
?>

<!-- HTML -->
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pharmacy Inventory Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <!-- HEADER -->
    <div class="card mb-4">
        <div class="card-body text-center">
            <h2 class="fw-semibold">Pharmacy Inventory Manager</h2>
        </div>
    </div>

    <!-- FORM -->
    <div class="card mb-4">
        <div class="card-body">
            
            <form method="POST">

                <!-- INPUTAN NAMA OBAT -->
                <div class="mb-3">
                    <input type="text" class="form-control" name="obat" placeholder="Masukkan Nama Obat (Paracetamol)">
                </div>
                <!-- INPUTAN URL -->
                <div class="mb-3">
                    <input type="text" class="form-control" name="foto" placeholder="Link Foto JPG (piscum.photos)">
                </div>
                <!-- INPUTAN DESKRIPSI -->
                <div class="mb-3">
                    <input type="text" class="form-control mb-2" name="deskripsi" placeholder="Masukkan Deskripsi Obat">
                </div>
                <!-- KATEGORI SELECT -->
                <div class="mb-3">
                    <select name="kategori" class="form-select mb-2">
                        <option value="Tablet">Tablet</option>
                        <option value="Sirup">Sirup</option>
                        <option value="Vitamin">Vitamin</option>
                        <option value="Alat Kesehatan">Alat Kesehatan</option>
                    </select>
                </div>
                <!-- SUBMIT BUTTON -->
                <div class="mb-3">
                    <button type="submit" name="simpan" class="btn btn-success w-100">Simpan ke Stok Obat</button>
                </div>

            </form>

            <!-- FILTER BUTTONS -->
            <div class="my-3 text-center">
                <button class="btn btn-primary filter-btn" data-filter="Semua">Semua</button>
                <button class="btn btn-primary filter-btn" data-filter="Tablet">Tablet</button>
                <button class="btn btn-primary filter-btn" data-filter="Sirup">Sirup</button>
                <button class="btn btn-primary filter-btn" data-filter="Vitamin">Vitamin</button>
                <button class="btn btn-primary filter-btn" data-filter="Alat Kesehatan">Alkes</button>
            </div>

        </div>
    </div>

    <!-- SEARCH -->
    <div class="mb-3">
        <input type="text" id="searchInput" class="form-control mb-3" placeholder="Cari nama obat...">
    </div>

    <!-- DISPLAY -->
    <div class="card p-4 shadow-sm">
        <div class="row">

            <!-- perulangan data inputan -->

            <?php foreach ($data ?? [] as $item) : ?>
                <div class="col-md-4 mb-3 card-item" data-kategori="<?= $item['kategori'] ?>">

                    <div class="card h-100  shadow-sm">
                        <!-- FOTO -->
                        <img src="<?= $item['foto'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <!-- ISI -->
                        <div class="card-body text-center">
                            <h5 class="card-title"><?= $item['obat'] ?></h5>
                            <h6><?= $item['kategori'] ?></h6>
                            <p><?= $item['deskripsi'] ?></p>

                            <button class="btn btn-danger btn-sm delete-btn" data-nama="<?= $item['obat'] ?>">Hapus</button>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>

        </div>
    </div>

    <!-- JS -->
    <script>
        // TOMBOL FILTER
        // ambil semua tombol filter
        document.querySelectorAll(".filter-btn").forEach(btn => {

            // ketika tombol diklik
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
        
        // SEARCH
        // ambil input search berdasarkan id "searchInput"
        document.getElementById("searchInput").addEventListener("keyup", function() {

            // ambil nilai yang diketik user, lalu ubah ke huruf kecil
            // supaya pencarian tidak sensitif huruf besar/kecil
            let keyword = this.value.toLowerCase();

            // ambil semua card obat
            document.querySelectorAll(".card-item").forEach(card => {

                // ambil nama obat di dalam card
                // lalu ubah ke huruf kecil agar konsisten
                let nama = card.querySelector("h5").innerText.toLowerCase();

                // cek apakah nama obat mengandung keyword yang diketik user
                if (nama.includes(keyword)) {

                    // jika cocok → tampilkan card
                    card.style.display = "block";

                } else {

                    // jika tidak cocok → sembunyikan card
                    card.style.display = "none";

                }

            });

        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>