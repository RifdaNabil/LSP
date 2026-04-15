<?php
// Function untuk mengambil data dari json
function readData()
{
    // nama file json yang mau diambil
    $file="task.json";

    // cek apakah file json sudah ada
    // kalau belum buat file json dengan isi array kosong
    if (!file_exists($file)) {
        file_put_contents($file,json_encode([]));
    }

    // ambil isi file json lalu ubah dari object ke array
    return json_decode(file_get_contents($file),true);
}

// Function untuk menyimpan data ke json
function saveData($data)
{
    // simpan data ke json dengan format yang rapi
    file_put_contents("task.json", json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

// ambil data json untuk ditampilkan di halaman
$data=readData();

// cek apakah tombol selesai sudah ditekan
if (isset($_POST['status'])) { 
    // ambil index item yang diklik 
    $index = $_POST['index']; 
    
    // ubah status jadi selesai 
    $data[$index]['status'] = "Selesai"; 
    
    // simpan perubahan 
    saveData($data); 
    // refresh halaman 
    header("Location: task.php"); 
    exit; 
} 

// cek apakah tombol tambah sudah ditekan
if (isset($_POST["tambah"])) {
    // ambil semua nilai dalam inputan
    $tugas =$_POST["tugas"];
    $deskripsi =$_POST["deskripsi"];
    $foto =$_POST["foto"];
    $kategori =$_POST["kategori"];

    // tambahkan data baru ke dalam array
    $data[]=[
        "tugas" => $tugas,
        "deskripsi" => $deskripsi,
        "foto" => $foto,
        "kategori" => $kategori,
        "status" => "Belum Selesai"
    ];

    // simpan data baru ke json
    saveData($data);
    // refresh halaman setelah simpan lalu kembali ke task.php
    header("Location: task.php");
    exit;
}
?>

<!-- HTML -->
<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Mini Task Manager</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
    <body>

        <div class="card mb-4">
            <div class="card-body">

                <!-- HEADER -->
                <h2 class="fw-bold text-center mb-4">Mini Task Manager</h2>

                <!-- FORM -->
                <form action="" method="POST">

                    <!-- INPUTAN NAMA TUGAS -->
                    <div class="mb-3">
                        <input type="text" class="form-control" name="tugas" placeholder="Masukkan Nama Tugas">
                    </div>
                    <!-- INPUTAN DESKRIPSI -->
                    <div class="mb-3">
                        <input type="text" class="form-control" name="deskripsi" placeholder="Masukkan Deskripsi Tugas">
                    </div>
                    <!-- INPUTAN URL -->
                    <div class="mb-3">
                        <input type="text" class="form-control" name="foto" placeholder="Masukkan Link Gambar (.jpg)">
                    </div>
                    <!-- KATEGORI -->
                    <div class="mb-3">
                        <select class="form-select mb-2" name="kategori" required>
                            <option value="" disabled selected>--Pilih Kategori--</option>
                            <option value="Sekolah">Sekolah</option>
                            <option value="Pribadi">Pribadi</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <!-- SUBMIT -->
                    <div class="mb-3">
                        <button type="submit" class="btn btn-success w-100" name="tambah">Tambah Tugas</button>
                    </div>

                </form>

            </div>
        </div>

        <!-- FILTER -->
        <div class="mb-3 text-center">
            <button class="btn btn-primary filter-btn" data-filter="Semua">Semua</button>
            <button class="btn btn-primary filter-btn" data-filter="Sekolah">Sekolah</button>
            <button class="btn btn-primary filter-btn" data-filter="Pribadi">Pribadi</button>
            <button class="btn btn-primary filter-btn" data-filter="Lainnya">Lainnya</button>
        </div>

        <!-- DISPLAY -->
        <div class="card mb-3 p-4">
            <div class="row">

                <!-- perulangan data inputan -->
                <?php foreach ($data ?? [] as $index => $item) : ?>

                    <div class="card-item col-md-4 mb-3" data-kategori="<?= $item['kategori'] ?>">

                        <div class="card h-100">

                            <!-- FOTO -->
                            <img src="<?= $item["foto"] ?>" class="card-img-top" style="height:200px; object-fit:cover;" alt="Foto Tugas">

                            <!-- ISI -->
                            <div class="card-body text-center">
                                
                                <!-- NAMA TUGAS -->
                                <h5 class="card-title"><?= $item['tugas'] ?></h5>
                                
                                <!-- KATEGORI -->
                                <h6 class="badge text-bg-secondary"><?= $item['kategori'] ?></h6>
                                
                                <!-- DESKRIPSI -->
                                <p><?= $item['deskripsi'] ?></p>
                                
                                <!-- STATUS -->
                                <?php if ($item['status'] == "Selesai") : ?> 
                                    <span class="badge bg-success">Selesai</span> 
                                <?php else : ?> 
                                    <span class="badge bg-warning text-dark">Belum Selesai</span> 
                                <?php endif; ?>

                            </div>

                        <!-- TOMBOL SELESAI/BELUM -->
                        <div class= "p-2">
                            <?php if ($item['status'] == "Belum Selesai") : ?>

                                <!-- kirim ke PHP -->
                                <form method="POST">
                                    <input type="hidden" name="index" value="<?= $index ?>">
                                    <button name="status" class="btn btn-info w-100">Tandai Selesai</button>
                                </form>
                            <?php else : ?>
                                <button class="btn btn-secondary w-100" disabled>Selesai</button>
                            <?php endif; ?>

                            <!-- TOMBOL HAPUS -->
                            <button name="hapus" class="btn btn-outline-danger w-100">Hapus</button>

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
</script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
    </body>
</html>
