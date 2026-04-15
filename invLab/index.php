<?php
  // Function untuk mengambil data json
  function readData()
  {
    // nama file json yang mau diambil
    $file = "inventory.json";
    // Cek file json apakah sudah ada kalau belum buat file json dengan isi array kosong
    if (!file_exists($file)) {
      file_put_contents($file, json_encode([]));
    }
    // Membaca data dari inventory.json disimpan ke variabel $data
    $data = file_get_contents($file);
    // mengembalikan nilai berbentuk array dari object
    return json_decode($data, true);
  }

  // Function untuk menyimpan data
  function saveData($data)
  {
    file_put_contents(
      "inventory.json",
      json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
    );
  }

  // Proses ketika tombol simpan ditekan
  $errors = [];
    $nama = "";
    $foto = "";
    $kategori = "";
  if (isset($_POST["tambah"])) {
    // Ambil semua nilai di dalam input
    $nama = $_POST["nama"];
    $foto = $_POST["foto"];
    $kategori = $_POST["kategori"];
  
    // Validasi Input Nama Perangkat
    if ($nama == "") {
      $errors[] = "Nama perangkat wajib diisi.";
    }

    // Validasi Input untuk url foto
    if ($foto == "") {
      $errors[] = "URL foto wajib diisi.";
    } elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {
      $errors[] = "Format URL tidak valid.";
    } else {
      // Validasi ekstensi gambar
      $allowedExtensions = ["jpg"];
      // Mendapatkan ekstensi dari sebuah url
      $ext = strtolower(
        pathinfo(
          parse_url($foto, PHP_URL_PATH),
          PATHINFO_EXTENSION
        )
      );

      if (!in_array($ext, $allowedExtensions)) {
        $errors[] = "URL harus berupa file gambar .jpg";
      }
    }

    // Jika tidak ada error simpan data
    if (empty($errors)) {
      // panggil function readData()
      $data = readData();

      // MODE EDIT
  if (isset($_POST["id"])) {

    foreach ($data as &$item) {
      if ($item["id"] == $_POST["id"]) {
        $item["nama"] = $nama;
        $item["foto"] = $foto;
        $item["kategori"] = $kategori;
        break;
      }
    }
      }else{
      // MODE TAMBAH
      $data[] = [
        "id" => time(),
        "nama" => $nama,
        "foto" => $foto,
        "kategori" => $kategori
      ];
      }

      // simpan data
      saveData($data);
      header("Location: index.php");
      exit;
    }
  }
  // hapus data
  if (isset($_GET["hapus"])) {
    $id = $_GET["hapus"];
    $data = readData();

    $data = array_filter($data, function ($item) use ($id) {
      return $item["id"] != $id;
    });
    saveData(array_values($data));
    header("Location: index.php");
    exit;
  }
  // edit data
  $editData = null;
  if (isset($_GET["edit"])) {
    $id = $_GET["edit"];
    $data = readData();

    foreach ($data as $item) {
      if ($item["id"] == $id) {
        $editData = $item;
        break;
      }
    }
  }

  $data = readData();
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inventory Lab</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
  <div class="container py-5">
    <h1 class="mb-4 text-center">Lab Inventory Manger</h1>

    <div class="card mb-4">
      <div class="card-body">
        <!-- Menampilkan pesan validasi error -->
        <?php if (!empty($errors)) : ?>
          <div class="alert alert-danger">
            <ul class="mb-0">
              <?php foreach ($errors as $error) : ?>
                <li><?= $error ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form action="" method="POST">
          <!-- Input Nama Perangkat -->
          <div class="mb-3">
            <input type="text"name="nama"class="form-control"placeholder="Nama Perangkat" value="<?= $editData['nama'] ?? "" ?>" />
          </div>
          <!-- Input URL Foto -->
          <div class="mb-3">
            <input
              type="text"name="foto"class="form-control"placeholder="Link Gambar .jpg" value="<?= $editData['foto'] ?? "" ?>" />
          </div>
          <!-- Kategori Select -->
          <div class="mb-3">
            <select name="kategori" class="form-select">
              <option value="PC" <?= ($editData['kategori'] ?? '') === 'PC' ? 'selected' : '' ?>>PC</option>
              <option value="Laptop" <?= ($editData['kategori'] ?? '') === 'Laptop' ? 'selected' : '' ?>>Laptop</option>
              <option value="Networking" <?= ($editData['kategori'] ?? '') === 'Networking' ? 'selected' : '' ?>>Networking</option>
            </select>
          </div>
          <!-- Simpan Button -->
          <button type="submit"name="tambah"class="btn btn-md btn-primary">Simpan</button>
        </form>

      </div>
    </div>
    <!-- Filter Buttons -->
    <div class="text-center mb-4">
      <button class="btn btn-primary filter-btn" data-filter="Semua">Semua</button>
      <button class="btn btn-primary filter-btn" data-filter="PC">PC</button>
      <button class="btn btn-primary filter-btn" data-filter="Laptop">Laptop</button>
      <button class="btn btn-primary filter-btn" data-filter="Networking">Networking</button>
    </div>
    <!-- Card Items -->
    <div class="row">
      <?php foreach ($data as $item) : ?>
        <div class="col-md-4 mb-4 card-item" data-kategori="<?= $item['kategori'] ?>">

          <div class="card h-100 shadow-md">
            <!-- Gambar Perangkat -->
            <img src="<?= $item["foto"] ?>"style="height: 200px; object-fit: cover;" />
          <div class="card-body text-center">
            <!-- Nama Perangkat -->
            <h5 class="card-title"><?= $item["nama"] ?></h5>
            <!-- Kategori Perangkat -->
            <p class="mb-1"><?= $item["kategori"] ?></p>
          <!-- Hapus Button -->
          <a href="?hapus=<?= $item['id'] ?>" class="btn btn-sm btn-danger"onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
          <!-- Edit Button -->
          <a href="?edit=<?= $item['id'] ?>" class="btn btn-sm btn-secondary" onclick="return confirm('Yakin ingin mengedit?')">Edit</a>
        
          </div>
        </div>

        </div>
      <?php endforeach; ?>
    </div>

  </div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <script>
    document.querySelectorAll(".filter-btn").forEach((button) => {
      button.addEventListener("click", function() {
        let kategori = this.dataset.filter;

        document.querySelectorAll(".card-item").forEach((card) => {

          if (kategori === "Semua" || card.dataset.kategori === kategori) {
            card.style.display = "block";
          } else {
            card.style.display = "none";
          }

        });
      });
    });
  </script>
</body>

</html>