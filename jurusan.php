
<?php require_once __DIR__ . '/jurusan_data.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurusan - PPDB SMK PGRI 2 Ponorogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f3f6fc; font-family: Arial, sans-serif; }
        .navbar { background: #123d70; }
        .hero {
            background: linear-gradient(120deg, #16477f, #287dcc);
            color: white; padding: 65px 20px; text-align: center;
        }
        .jurusan-card {
            border: 0; border-radius: 18px; overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,.08);
            height: 100%; transition: .2s;
        }
        .jurusan-card:hover { transform: translateY(-5px); }
        .jurusan-image {
            display: block;
            width: 100%;
            height: 155px;
            object-fit: cover;
            border-radius: 12px;
            margin: 0 auto 20px;
        }
        .jurusan-image-dkv {
            height: auto;
            object-fit: contain;
        }
        .jurusan-icon {
            width: 85px; height: 85px; border-radius: 20px;
            background: #e8f1ff; color: #1769c2;
            display: flex; align-items: center; justify-content: center;
            font-size: 42px; margin: 0 auto 20px;
        }
        .btn-primary { background: #1769c2; border: 0; }
        footer { background: #123d70; color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-mortarboard-fill me-2"></i>PPDB SMK PGRI 2
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <div class="navbar-nav ms-auto align-items-lg-center">
                <a class="nav-link" href="index.php">Beranda</a>
                <a class="nav-link active" href="jurusan.php">Jurusan</a>
                <a class="nav-link" href="pendaftaran.php">Pendaftaran</a>
                <a class="btn btn-light btn-sm ms-lg-3 mt-2 mt-lg-0" href="login_admin.php">Login Admin</a>
            </div>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <span class="badge bg-light text-primary mb-3 p-2">Pilihan Program Keahlian</span>
        <h1 class="fw-bold">Pilihan Jurusan</h1>
        <p class="mb-0">Kenali program keahlian dan pilih jurusan sesuai minat serta bakatmu.</p>
    </div>
</section>

<main class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold" style="color:#123d70">Program Keahlian</h2>
        <p class="text-secondary">SMK PGRI 2 Ponorogo menyediakan pilihan jurusan berikut.</p>
    </div>

    <div class="row g-4 justify-content-center">
        <?php foreach ($jurusanPPDB as $kode => $jurusanItem): ?>
            <div class="col-md-6 col-xl-4">
                <div class="card jurusan-card p-4 text-center">
                    <div class="card-body">
                        <img class="jurusan-image <?= $kode === 'DKV' ? 'jurusan-image-dkv' : '' ?>"
                             src="assets/jurusan/<?= htmlspecialchars($jurusanItem['gambar']) ?>"
                             alt="Ilustrasi <?= htmlspecialchars($jurusanItem['nama']) ?>">
                        <div class="jurusan-icon"><i class="bi <?= htmlspecialchars($jurusanItem['ikon']) ?>"></i></div>
                        <h3 class="fw-bold"><?= htmlspecialchars($jurusanItem['nama']) ?></h3>
                        <span class="badge text-bg-primary mb-3"><?= htmlspecialchars($kode) ?></span>
                        <p class="text-secondary"><?= htmlspecialchars($jurusanItem['deskripsi']) ?></p>
                        <a href="pendaftaran.php?jurusan=<?= urlencode($kode) ?>" class="btn btn-primary px-4">
                            Pilih Jurusan <?= htmlspecialchars($kode) ?> <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center mt-5">
        <h4 class="fw-bold">Sudah menentukan pilihan jurusan?</h4>
        <p class="text-secondary">Silakan lanjutkan ke formulir pendaftaran PPDB.</p>
        <a href="pendaftaran.php" class="btn btn-primary btn-lg px-4">
            Daftar Sekarang <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
</main>

<footer class="py-4 text-center">
    <div class="container">
        <p class="mb-0">© 2026 PPDB SMK PGRI 2 Ponorogo</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
