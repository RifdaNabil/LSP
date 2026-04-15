<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Traveling Nusantara - Paket Liburan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    .hero {
      background: linear-gradient(180deg, rgba(0,0,0,.55), rgba(0,0,0,.35)),
                  url("https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1600&q=80");
      background-size: cover;
      background-position: center;
      min-height: 78vh;
      display: flex;
      align-items: center;
      color: white;
    }
    .badge-price {
      font-size: .95rem;
      padding: .55rem .75rem;
      border-radius: 999px;
    }
    .icon-dot {
      width: 10px; height: 10px; border-radius: 50%;
      display: inline-block; margin-right: 8px;
    }
    .video-wrap {
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0 12px 30px rgba(0,0,0,.15);
    }
    .card-hover:hover { transform: translateY(-4px); transition: .2s ease; }
    footer a { text-decoration: none; }
  </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Traveling Nusantara</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#paket">Paket</a></li>
        <li class="nav-item"><a class="nav-link" href="#video">Video</a></li>
        <li class="nav-item"><a class="nav-link" href="#testimoni">Testimoni</a></li>
        <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
      </ul>
      <a class="btn btn-primary ms-lg-3" href="#paket">Booking Sekarang</a>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="container py-5">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <h1 class="display-5 fw-bold">Jelajahi Indonesia, Tanpa Ribet.</h1>
        <p class="lead mt-3 mb-4">
          Pilih paket liburan terbaik — hemat, nyaman, dan punya dokumentasi keren.
          Cocok untuk keluarga, pasangan, atau healing bareng teman.
        </p>
        <div class="d-flex gap-2 flex-wrap">
          <a href="#paket" class="btn btn-primary btn-lg">Lihat Paket</a>
          <a href="#video" class="btn btn-outline-light btn-lg">Tonton Video</a>
        </div>
        <div class="mt-4 small">
          <span class="icon-dot bg-success"></span>Guide ramah & profesional
          <span class="ms-3"><span class="icon-dot bg-warning"></span>Jadwal fleksibel</span>
          <span class="ms-3"><span class="icon-dot bg-info"></span>Spot foto terbaik</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- HIGHLIGHTS -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="p-4 bg-white rounded-4 shadow-sm h-100">
          <h5 class="fw-bold">Itinerary Terarah</h5>
          <p class="mb-0 text-muted">Rute sudah disusun, kamu tinggal nikmati perjalanan.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-4 bg-white rounded-4 shadow-sm h-100">
          <h5 class="fw-bold">Harga Transparan</h5>
          <p class="mb-0 text-muted">Tanpa biaya tersembunyi. Semua jelas dari awal.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-4 bg-white rounded-4 shadow-sm h-100">
          <h5 class="fw-bold">Bonus Dokumentasi</h5>
          <p class="mb-0 text-muted">Tambahan fotografer/dron untuk momen tak terlupakan.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PAKET -->
<section id="paket" class="py-5">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="fw-bold">Paket Traveling</h2>
      <p class="text-muted mb-0">Pilih paket sesuai kebutuhan dan budget kamu.</p>
    </div>

    <div class="row g-4">
      <!-- Paket A -->
      <div class="col-md-4">
        <div class="card card-hover h-100 shadow-sm border-0 rounded-4 overflow-hidden">
          <img
            src="https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=1200&q=80"
            class="card-img-top" alt="Paket A">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <h5 class="card-title fw-bold mb-1">Paket A</h5>
              <span class="badge text-bg-success badge-price">Rp 600.000</span>
            </div>
            <p class="text-muted small mb-3">Cocok untuk trip singkat yang tetap seru.</p>
            <ul class="small text-muted mb-4">
              <li>Transport lokal</li>
              <li>Guide & dokumentasi basic</li>
              <li>2–3 destinasi pilihan</li>
            </ul>
            <a href="pesan.php" class="btn btn-outline-primary w-100">Pilih Paket A</a>
          </div>
        </div>
      </div>

      <!-- Paket B -->
      <div class="col-md-4">
        <div class="card card-hover h-100 shadow border-0 rounded-4 overflow-hidden">
          <img
            src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80"
            class="card-img-top" alt="Paket B">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <h5 class="card-title fw-bold mb-1">Paket B</h5>
              <span class="badge text-bg-primary badge-price">Rp 700.000</span>
            </div>
            <p class="text-muted small mb-3">Pilihan favorit untuk pengalaman lebih lengkap.</p>
            <ul class="small text-muted mb-4">
              <li>Transport + tiket masuk</li>
              <li>Guide + spot foto recommended</li>
              <li>3–4 destinasi pilihan</li>
            </ul>
            <a href="pesan.php" class="btn btn-primary w-100">Pilih Paket B</a>
          </div>
        </div>
      </div>

      <!-- Paket C -->
      <div class="col-md-4">
        <div class="card card-hover h-100 shadow-sm border-0 rounded-4 overflow-hidden">
          <img
            src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1200&q=80"
            class="card-img-top" alt="Paket C">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <h5 class="card-title fw-bold mb-1">Paket C</h5>
              <span class="badge text-bg-warning badge-price">Rp 800.000</span>
            </div>
            <p class="text-muted small mb-3">Untuk yang mau puas explore + lebih nyaman.</p>
            <ul class="small text-muted mb-4">
              <li>Transport + tiket + snack</li>
              <li>Guide premium + rekomendasi kuliner</li>
              <li>4–5 destinasi pilihan</li>
            </ul>
            <a href="pesan.php" class="btn btn-outline-primary w-100">Pilih Paket C</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Tambahan -->
    <div class="row mt-5 g-4">
      <div class="col-lg-6">
        <div class="p-4 rounded-4 bg-light h-100">
          <h5 class="fw-bold">Tambahan Layanan</h5>
          <p class="text-muted mb-2">Bisa ditambahkan saat booking:</p>
          <ul class="mb-0 text-muted">
            <li>Fotografer: Rp 50.000</li>
            <li>Dron: Rp 100.000</li>
            <li>Tanpa tambahan: Rp 0</li>
          </ul>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="p-4 rounded-4 bg-primary text-white h-100">
          <h5 class="fw-bold">Promo Mingguan</h5>
          <p class="mb-3">Booking hari ini dapat konsultasi itinerary gratis.</p>
          <a href="#kontak" class="btn btn-light">Konsultasi Sekarang</a>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- VIDEO -->
<section id="video" class="py-5 bg-light">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <h2 class="fw-bold">Lihat Vibes Perjalanannya</h2>
        <p class="text-muted">
          Video singkat untuk gambaran destinasi, suasana trip, dan momen dokumentasi.
          (Bisa pakai YouTube embed atau video MP4 sendiri.)
        </p>
        <div class="d-flex gap-2 flex-wrap">
          <a class="btn btn-primary" href="#kontak">Booking & Tanya-tanya</a>
          <a class="btn btn-outline-secondary" href="#paket">Kembali ke Paket</a>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="video-wrap">
          <!-- OPSI 1: YouTube Embed (ganti videoId) -->
          <div class="ratio ratio-16x9">
            <iframe
              src="https://www.youtube.com/embed/Scxs7L0vhZ4"
              title="Travel Video"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
              allowfullscreen>
            </iframe>
          </div>

          <!-- OPSI 2: Video MP4 (hapus komentar kalau mau pakai mp4)
          <video controls class="w-100">
            <source src="assets/travel.mp4" type="video/mp4">
          </video>
          -->
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONI -->
<section id="testimoni" class="py-5">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="fw-bold">Testimoni</h2>
      <p class="text-muted mb-0">Beberapa kata dari pelanggan kami.</p>
    </div>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="p-4 border rounded-4 h-100">
          <p class="mb-3">“Trip-nya rapi, ga ribet. Foto-fotonya juga bagus!”</p>
          <div class="fw-bold">Rina</div>
          <div class="text-muted small">Paket B</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-4 border rounded-4 h-100">
          <p class="mb-3">“Guide-nya ramah, itinerary pas banget. Worth it.”</p>
          <div class="fw-bold">Dimas</div>
          <div class="text-muted small">Paket C</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-4 border rounded-4 h-100">
          <p class="mb-3">“Budget friendly, cocok buat short getaway.”</p>
          <div class="fw-bold">Sari</div>
          <div class="text-muted small">Paket A</div>
        </div>
      </div>
    </div>
  </div>
</section>



<!-- FOOTER -->
<footer class="py-4 bg-dark text-white">
  <div class="container">
    <div class="row g-3 align-items-center">
      <div class="col-md-6">
        <div class="fw-bold">Traveling Nusantara</div>
        <div class="text-white-50 small">
          © <span id="year"></span> Semua hak dilindungi. Liburan jadi lebih mudah.
        </div>
      </div>
      <div class="col-md-6 text-md-end">
        <a class="text-white-50 me-3" href="#paket">Paket</a>
        <a class="text-white-50 me-3" href="#video">Video</a>
        <a class="text-white-50 me-3" href="#kontak">Kontak</a>
        <a class="text-white-50" href="#">Kebijakan</a>
      </div>
    </div>
  </div>
</footer>

<script>
  document.getElementById("year").textContent = new Date().getFullYear();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>