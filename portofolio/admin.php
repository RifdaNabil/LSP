<?php
// Function mengambil data dari JSON
function readData()
{
    // nama file JSON yang akan diambil
    $file = "porto.json";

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
    file_put_contents("porto.json", json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

// ambil data JSON untuk ditampilkan di halaman
$data = readData();


// cek apakah tombol simpan ditekan
if (isset($_POST['simpan'])) {
    // ambil semua nilai dalam inputan
    $judul = $_POST["judul"];
    $foto = $_POST["url"];
    $kategori = $_POST["kategori"];
    $ringkasan = $_POST["ringkasan"];

    // tambah data ke dalam array
    $data[] = [
        "judul" => $judul,
        "foto" => $foto,
        "kategori" => $kategori,
        "ringkasan" => $ringkasan,
    ];

    // simpan data ke JSON
    saveData($data);
    // refresh halaman setelah simpan
    header("Location: porto.php");
    exit;
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg bg-tertiary">
        <div class="container">
            <a class="navbar-brand" href="#">My Blog</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link active" aria-current="page" href="#">Home</a>
                    <a class="nav-link" href="#">Blog Posts</a>
                    <a class="nav-link ms-4" href="#">Admin Panel</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- FORM -->
    <div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-body p-4">

                    <!-- HEADER -->
                    <h2 class="fw-bold">Manage Post</h2>
                    <p class="text-muted">Tambahkan artikel baru untuk dipublikasikan di blog.</p>

                    <!-- FORM -->
                    <form action="" method="POST">

                        <!-- INPUT JUDUL -->
                        <div class="mb-3">
                            <input type="text" class="form-control" name="judul" placeholder="Masukkan Judul Artikel">
                        </div>

                        <!-- INPUT LINK FOTO -->
                        <div class="mb-3">
                            <input type="text" class="form-control" name="url" placeholder="URL Gambar Thumbnail (JPG/PNG)">
                        </div>

                        <!-- KATEGORI -->
                        <div class="mb-3">
                            <select class="form-select mb-2" name="kategori" required>
                                <option value="" disabled selected>--Kategori--</option>
                                <option value="Teknologi">Teknologi</option>
                                <option value="Edukasi">Edukasi</option>
                                <option value="Lifestyle">Lifestyle</option>
                            </select>
                        </div>

                        <!-- INPUT RINGKASAN -->
                        <div class="mb-3">
                            <textarea name="ringkasan" class="form-control" placeholder="Ringkasan singkat Artikel..."></textarea>
                        </div>

                        <!-- SUBMIT -->
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary w-100" name="simpan">
                                Publish Article
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>