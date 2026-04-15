<!-- PHP -->
<?php
// Function untuk mengambil data json  
function readData()
{
    // nama file json yang mau diambil
    $file = "data.json";
    // Cek file json apakah sudah ada kalau belum buat file json dengan isi array kosong
    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }
    // baca isi file lalu ubah dari object ke array
    return json_decode(file_get_contents($file), true);
}
// function untuk menyimpan data ke json
function saveData($data)
{
    file_put_contents("data.json", json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}
// inisialisasi variabel
$errors = [];
$nama = "";
$foto = "";
$kategori = "";
$deskripsi = "";
// cek apakah tombol simpan sudah ditekan
if (isset($_POST["simpan"])) {
    // kalau sudah, ambil semua nilai di dalam input
    $nama = $_POST["nama"];
    $foto = $_POST["foto"];
    $kategori = $_POST["kategori"];
    $deskripsi = $_POST["deskripsi"];

    // VALIDASI INPUTAN
    // validasi input nama makanan
    if ($nama == "") {
        $errors[] = "Nama makanan wajib diisi.";
    }
    // validasi input url foto
    if ($foto == "") {
        $errors[] = "URL foto wajib diisi.";
        // validasi format url foto
    } elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {
        $errors[] = "URL foto tidak valid.";
    }
    // validasi input deskripsi
    if ($deskripsi == "") {
        $errors[] = "Deskripsi wajib diisi.";
    }

    // kalau tidak ada error, simpan data ke json
    if (empty($errors)) {
        // ambil data lama dari json
        $data = readData();
        // tambahkan data baru ke array data lama
        $data[] = [
            "nama" => $nama,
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
}
// ambil data dari json untuk ditampilkan di halaman
$data = readData();
?>
<!-- HTML -->
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>mini galerie de recettes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container py-4">
        <h2 class="mb-4 text-center">mini galerie de recettes</h2>

        <!-- MENAMPILKAN ERROR -->
        <?php if (!empty($errors)) : ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error) : ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- FORM TAMBAH RESEP -->
        <form action="" method="POST">
            <div class="card p-4 mb-4">
                <!-- INPUT NAMA MAKANAN -->
                <div class="mb-3">
                    <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Makanan (contoh: Nasi Goreng)">
                </div>
                <!-- INPUT URL FOTO -->
                <div class="mb-3">
                    <input type="text" name="foto" class="form-control mb-2" placeholder="URL Foto">
                </div>
                <!-- DROPDOWN KATEGORI -->
                <select name="kategori" class="form-select mb-2">
                    <option>Semua</option>
                    <option>Makanan Berat</option>
                    <option>Snack</option>
                    <option>Minuman</option>
                </select>
                <!-- INPUT DESKRIPSI -->
                <textarea name="deskripsi" class="form-control mb-2" placeholder="Deskripsi Singkat Resep"></textarea>
                <!-- TOMBOL SIMPAN -->
                <button type="submit" name="simpan" class="btn btn-success w-100">Simpan ke Galeri</button>
            </div>
        </form>

        <hr>
        <!-- FILTER KATEGORI -->
        <div class="mb-3 text-center">
            <!-- tombol filter -->
            <button class="btn btn-primary filter-btn" data-filter="Semua">Semua</button>
            <button class="btn btn-primary filter-btn" data-filter="Makanan Berat">Makanan Berat</button>
            <button class="btn btn-primary filter-btn" data-filter="Snack">Snack</button>
            <button class="btn btn-primary filter-btn" data-filter="Minuman">Minuman</button>
        </div>
        <!-- LIST CARD -->
        <div class="card p-4 shadow-sm">
            <div class="row">
                <!-- perulangan data inputan -->
                <?php foreach ($data as $item) : ?>
                    <div class="col-md-4 mb-3 card-item" data-kategori="<?= $item['kategori'] ?>">

                        <div class="card h-100  shadow-sm">
                            <!-- FOTO -->
                            <img src="<?= $item['foto'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                            <!-- ISI -->
                            <div class="card-body text-center">
                                <h5 class="card-title"><?= $item['nama'] ?></h5>
                                <h6><?= $item['kategori'] ?></h6>
                                <p><?= $item['deskripsi'] ?></p>

                                <button class="btn btn-danger btn-sm delete-btn" data-nama="<?= $item['nama'] ?>">Hapus</button>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
    <!-- JS -->
    <script>
        // ambil semua tombol filter
        document.querySelectorAll(".filter-btn").forEach(btn => {
            // ketika tombol filter diklik
            btn.addEventListener("click", function() {
                // ambil nilai filter dari data-filter
                let k = this.dataset.filter;
                // loop semua card-item
                document.querySelectorAll(".card-item").forEach(card => {
                    // kalau semua kategori /semua
                    if (k === "Semua" || card.dataset.kategori === k) {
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