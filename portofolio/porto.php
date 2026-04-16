<?php
// Function mengambil data dari JSON
function readData()
{
    // nama file yang akan diambil
    $file="porto.json";

    // cek apakah file json ada, kalau belum buat array kosong
    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }

    // ambil isi file JSON lalu ubah dari object ke array
    return json_decode(file_get_contents($file), true);
}

// Function menyimpan data ke JSON
function saveData($data)
{
    // simpan data ke JSON dengan format rapi
    file_put_contents("porto.json", json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

// ambil data JSON
$data=readData();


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
                    <a class="nav-link" href="#post">Blog Posts</a>
                    <a class="nav-link ms-4" href="admin.php">Admin Panel</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section id="hero" class="d-flex align-items-center bg-secondary bg-gradient text-white" style="min-height: 80vh;">
        <div class="container text-center">
            <!-- circle -->
            <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" fill="currentColor" class="bi bi-circle" viewBox="0 0 16 16">
                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
            </svg>
            
            <hr>
            <!-- nama -->
            <h2 class="mb-3">Halo, Saya Rifda Nabil</h2>
            <!-- role -->
            <p>Penulis Blog | SMK ISFI Banjarmasin</p>
            <!-- bio -->
            <p class="fst-italic">
                "Berbagi pengalaman dan wawasan melalui tulisan informatif dan inspiratif."
            </p>

        </div>

    </section>

    <!-- BLOG POST -->
    <section id="post" class="py-5">
        <div class="container">

            <h3 class="text-center mb-4">My Recent Posts</h3>

            <!-- filter -->
            <div class="mb-3 text-center">
                <button class="btn btn-outline-primary filter-btn active" data-filter="All Posts">All Posts</button>
                <button class="btn btn-outline-primary filter-btn" data-filter="Teknologi">Teknologi</button>
                <button class="btn btn-outline-primary filter-btn" data-filter="Edukasi">Edukasi</button>
                <button class="btn btn-outline-primary filter-btn" data-filter="Lifestyle">Lifestyle</button>
            </div>

            <!-- display -->
            <div class="card mb-3">
                <div class="row">

                    <!-- perulangan data -->
                    <?php foreach ($data as $item) : ?>

                    <div class="card-item col-md-4 mb-3" data-kategori="<?= $item['kategori'] ?>">

                            <div class="card h-100">

                                <!-- foto -->
                                <img src="<?= $item['foto'] ?>" class="card-img-top" style="height: 200px; object-fit:cover">

                                <div class="card-body text-center">

                                    <!-- judul -->
                                    <h5 class="card-title"><?= $item['judul'] ?></h5>

                                    <!-- kategori-->
                                    <p class="badge text-bg-secondary"><?= $item['kategori'] ?></p>

                                    <!-- ringkasan -->
                                    <p><?= $item['ringkasan'] ?></h6>

                                    <!-- tombol hapus -->
                                    <button type="reset" class="btn btn-outline-danger w-100">Hapus</button>
                                    
                                </div>
                                
                            </div>
                        </div>

                    <?php endforeach ; ?>
                </div>
            </div>
            </div>
        </div>

    </section>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>