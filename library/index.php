<?php
$file = "data.json";

// kalau file belum ada buat file baru dengan isi array kosong
if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

$data = json_decode(file_get_contents($file), true);

//SIMPAN DATA
if (isset($_POST['simpan'])) {

    $judul    = trim($_POST['judul'] ?? "");
    $nama  = trim($_POST['nama'] ?? "");
    $url    = trim($_POST['url'] ?? "");
    $kategori = $_POST['kategori'] ?? "";
    $status   = $_POST['status'];

    if ($judul && $url && $nama) {

        $data[] = [
            "id" => time(),
            "judul" => $judul,
            "nama" => $nama,
            "url" => $url,
            "kategori" => $kategori,
            "status" => $status
        ];

        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
        header("Location: index.php");
        exit;
    }
}

//HAPUS DATA
if (isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    $data = array_filter($data, function($b) use ($id) {
        return $b['id'] != $id;
    });

    file_put_contents($file, json_encode(array_values($data), JSON_PRETTY_PRINT));

    header("Location: index.php");
    exit;
}

//FILTER
$filter = $_GET['filter'] ?? "Semua";

if ($filter !== "Semua") {
    $data = array_filter($data, function($b) use ($filter) {
        return $b['kategori'] === $filter;
    });
}
?>

<!doctype html>
<html lang="en">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mini Library</ title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
    <body>
        <div class="container py-5">
            <div class="card mb-4">
                <div class="card-body">
                    <h1 class="text-center">Mini Library Dashboard</h1>
                    <p class="text-center">Aplikasi Pendataan Buku Perpustakaan Kelas</p>

                    <form method="POST">
                        <!-- INPUTAN JUDUL -->
                        <h3>Tambah Buku Baru</h3>
                        <div class="mb-3">
                            <input type="text" class="form-control" name="judul" placeholder="Masukkan Judul Buku">
                        </div>
                        <!-- INPUTAN NAMA PENULIS -->
                        <div class="mb-3">
                            <input type="text" class="form-control" name="nama" placeholder="Masukkan Nama Penulis">  
                        </div>
                        <!-- INPUTAN URL -->
                        <div class="mb-3">
                            <input type="text" class="form-control" name="url" placeholder="URL Foto JPG (piscum photos)">  
                        </div>
                        <!-- KATEGORI SELECT -->
                        <div class="mb-3">
                            <select name="kategori" class="form-select mb-2">
                            <option value="Fiksi">Fiksi</option>
                            <option value="Non Fiksi">Non Fiksi</option>
                            <option value="Pelajaran">Pelajaran</option>
                            </select>
                        </div>
                        <!-- STATUS SELECT -->
                        <div class="mb-3">
                            <select name="status" class="form-select mb-2">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Dipinjam">Dipinjam</option>
                            </select>
                        </div>
                        <!-- SUBMIT BUTTON -->
                        <div class="mb-3">
                            <button type="submit" name="simpan" class="btn btn-success w-100">Simpan Buku</button>
                        </div>
                    </form>
                    <!-- FILTER BUTTONS -->
                    <div class="my-3 text-center">
                        <a href="?filter=Semua" class="btn btn-primary">Semua</a>
                        <a href="?filter=Fiksi" class="btn btn-primary">Fiksi</a>
                        <a href="?filter=Non Fiksi" class="btn btn-primary">Non Fiksi</a>
                        <a href="?filter=Pelajaran" class="btn btn-primary">Pelajaran</a>
                    </div>
                    <!-- GALLERY -->
                    <div class="row">
                    <?php foreach ($data as $b): ?>
                        <?php if (!empty($b['judul'])): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <!-- gambar -->
                                <img src="<?= $b['url'] ?? "" ?>" style="height:200px; object-fit:cover;">
                                <div class="card-body text-center">
                                    <!-- judul -->
                                    <h5><?= $b['judul'] ?? "" ?></h5>
                                    <!-- nama penulis -->
                                    <p><?= $b['nama'] ?? "" ?></p>
                                    <!-- kategori -->
                                    <span class="badge bg-secondary"><?= $b['kategori'] ?? "" ?></span>
                                    <br><br>
                                    <!-- status -->
                                    <span class="badge <?= $b['status']=="Tersedia" ? "bg-success" : "bg-danger" ?>">
                                        <?= $b['status'] ?>
                                    </span>
                                    <br><br>
                                    <!-- tombol hapus -->
                                    <a href="?hapus=<?= $b['id'] ?>" class="badge bg-danger">Hapus</a>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    </div>
                    </div>
                </div>
            </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>