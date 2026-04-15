<!-- PHP -->
<?php
    // Function untuk mengambil data json
    function readData(){
        // nama file json yang mau diambil
        $file="siswa.json";

        // cek apakah file json sudah ada
        // kalau belum buat file json dengan isi array kosong
        if (!file_exists($file)){
            file_put_contents($file, json_encode([]));
        }

        // ambil isi file json lalu ubah dari object ke array
        return json_decode(file_get_contents($file), true);
    }

    // Function untuk menyimpan data ke json
    function saveData($data){
        // simpan data ke json dengan format yang rapi
        file_put_contents("siswa.json", json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    // inisialisasi variabel
    $errors = []; // array untuk menyimpan pesan error
    $nama = ""; // variabel untuk menyimpan nilai input nama
    $kelas = ""; // variabel untuk menyimpan nilai input kelas
    $foto = ""; // variabel untuk menyimpan nilai input url foto
    $status = ""; // variabel untuk menyimpan nilai input status kehadiran
    $alasan = ""; // variabel untuk menyimpan nilai input alasan izin

    $data = readData(); // ambil data dari json
    $editData = null; // penampung data edit

    // Ambil data edit
    if (isset($_GET['edit'])) {
        foreach ($data as $item) {
            if ($item['id'] == $_GET['edit']) {
                $editData = $item; // ambil data yg mau diedit
                break;
            }
        }
    }
    // cek apakah tombol simpan sudah ditekan
    if (isset($_POST["simpan"])) {
        // kalau sudah,ambil semua nilai di dalam input
        $nama = $_POST["nama"];
        $kelas = $_POST["kelas"];
        $foto = $_POST["foto"];
        $status = $_POST["status"];
        $alasan = $_POST["alasan"] ?? "";

    // VALIDASI INPUTAN
    // validasi nama
    if ($nama == "") {
        $errors[] = "Nama siswa wajib diisi.";
    }
    // validasi kelas
    if ($kelas == "") {
        $errors[] = "Kelas siswa wajib diisi.";
    }
    // validasi foto
    if ($foto == "") {
        $errors[] = "URL foto siswa wajib diisi.";
    
    // validasi format url foto
    }elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {
        $errors[] = "URL foto siswa tidak valid.";
    }
    // validasi status 
    if ($status == "") {
        $errors[] = "Status kehadiran wajib diisi.";
    }
    // validasi alasan izin
    if ($status == "Izin" && $alasan == ""){
        $errors[] = "Alasan wajib kalau izin";
    }

    // kalau tidak ada error, simpan data ke json
    if (empty($errors)) {
    
    // kalau EDIT
        if (!empty($_POST['id'])) {
            foreach ($data as &$item) {
                if ($item['id'] == $_POST['id']) {
                    $item['nama'] = $nama; // update nama
                    $item['kelas'] = $kelas; // update kelas
                    $item['foto'] = $foto; // update foto
                    $item['status'] = $status; // update status
                    $item['alasan'] = $status == "Izin" ? $alasan : ""; // update alasan
                    }
            }
        }

    //Tambah Data 
        // tambahkan data baru ke array data lama
        else {
            $data[] = [
                "id"=> time(),
                "nama" => $nama,
                "kelas" => $kelas,
                "foto" => $foto,
                "status" => $status,
                "alasan" => $status == "Izin" ? $alasan : ""
            ];
        }
        // simpan data baru ke json
        saveData($data);

        // refresh halaman supaya data langsung muncul
        header("Location: index.php");
        exit;
    }

    }
?>
<!-- HTML -->
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mini Student Attendance Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

    <div class="container py-4">

        <!-- HEADER -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body text-center">
                <h2 class="fw-semibold">Mini Student Attendance Tracker</h2>
                <p class="text-muted">Aplikasi Pendataan Kehadiran Siswa Sederhana</p>
            </div>
        </div>

        <!-- ERROR -->
        <?php if (!empty($errors)) : ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error) : ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- FORM -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">

                <form method="POST">

                    <p class="fw-semibold text-muted">Tambah Data Kehadiran Siswa</p>

                    <input type="text" name="nama" class="form-control mb-2" value="<?= $editData['nama'] ?? '' ?>" placeholder="Nama Siswa">
                    <input type="text" name="kelas" class="form-control mb-2" value="<?= $editData['kelas'] ?? '' ?>" placeholder="Kelas">
                    <input type="text" name="foto" class="form-control mb-2" value="<?= $editData['foto'] ?? '' ?>" placeholder="URL Foto">
                    <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

                    <select name="status" class="form-select mb-3">
                        <?php
                        $opsi = ["Hadir","Izin","Alpha"];
                        foreach ($opsi as $o) {
                            $selected = ($editData && $editData['status'] == $o) ? "selected" : "";
                            echo "<option value='$o' $selected>$o</option>";
                        }
                        ?>
                    </select>

                    <input type="text" name="alasan" id="alasanInput"
                    class="form-control mb-2 <?= ($editData && $editData['status']=='Izin') ? '' : 'd-none' ?>"
                    value="<?= $editData['alasan'] ?? '' ?>"
                    placeholder="Alasan izin">

                    <button type="submit" name="simpan" class="btn btn-success w-100">
                        Simpan Data Kehadiran
                    </button>

                </form>

            </div>
        </div>

        <!-- FILTER -->
        <div class="mb-4 text-center">
            <button class="btn btn-primary filter-btn" data-filter="Semua">Semua</button>
            <button class="btn btn-success filter-btn" data-filter="Hadir">Hadir</button>
            <button class="btn btn-warning filter-btn" data-filter="Izin">Izin</button>
            <button class="btn btn-danger filter-btn" data-filter="Alpha">Alpha</button>
        </div>

        <!-- LIST DATA KEHADIRAN -->
        <div class="card p-4 shadow-sm">
            <div class="row">

                <!-- perulangan data inputan -->
                <?php foreach($data as $item) : ?>
                    <div class="col-md-4 mb-3 card-item" data-status="<?= $item['status'] ?>">

                        <div class="card h-100 shadow-sm border-0 rounded-3">

                            <!-- FOTO -->
                            <img src="<?= $item['foto'] ?>" class="card-img-top rounded-top" style="height: 200px; object-fit: cover;">

                            <!-- ISI -->
                            <div class="card-body text-center">

                                <h5 class="card-title fw-semibold mb-1"><?= $item['nama'] ?></h5>
                                <p class="text-muted small mb-2"><?= $item['kelas'] ?></p>

                                <?php
                                    // menentukan warna badge berdasarkan status
                                    if ($item['status'] == "Hadir") {
                                        $warna = "success";
                                    } elseif ($item['status'] == "Izin") {
                                        $warna = "warning";
                                    } else {
                                        $warna = "dark";
                                    }
                                ?>

                                <span class="badge bg-<?= $warna ?> px-3 py-2 mb-2">
                                    <?= $item['status'] ?>
                                </span>

                                <div>
                                    <a href="?edit=<?= $item['id'] ?>" class="btn btn-warning btn-sm mt-2">
                                        Edit
                                    </a>
                                    <button class="btn btn-danger btn-sm mt-2">
                                        Hapus
                                    </button>
                                </div>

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

            // ketika tombol diklik
            btn.addEventListener("click", function(){

                // ambil nilai filter
                let filter = this.dataset.filter;

                // ambil semua card
                document.querySelectorAll(".card-item").forEach(card => {

                    // tampilkan semua atau sesuai filter
                    if (filter === "Semua" || card.dataset.status === filter){
                        card.style.display = "block";
                    } else {
                        card.style.display = "none";
                    }

                });
            });
        });
        // ALASAN
            const statusSelect = document.querySelector("select[name='status']");
            const alasanInput = document.getElementById("alasanInput");

            statusSelect.addEventListener("change", function(){
                if (this.value === "Izin"){
                    alasanInput.classList.remove("d-none");
                } else {
                    alasanInput.classList.add("d-none");
                    alasanInput.value = "";
                }
            });
    </script>
    
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>