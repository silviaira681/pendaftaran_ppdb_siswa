
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB SMK PGRI 2 Ponorogo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fc;
        }

        .navbar {
            background: #123d70;
            padding: 15px 0;
        }

        .navbar-brand {
            font-size: 21px;
            font-weight: bold;
        }

        .navbar .nav-link {
            color: #dce8f8;
            margin-left: 10px;
            transition: .3s;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: white;
        }

        .hero {
            min-height: 450px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 70px 20px;
            background: linear-gradient(120deg, #16477f, #287dcc);
            border-radius: 0 0 35px 35px;
        }

        .hero-content {
            max-width: 850px;
        }

        .hero h1 {
            font-size: 46px;
            font-weight: 800;
            line-height: 1.2;
            margin: 20px 0;
        }

        .hero p {
            font-size: 16px;
            line-height: 1.8;
        }

        .btn-daftar {
            background: white;
            color: #123d70;
            font-weight: bold;
            padding: 14px 28px;
            border-radius: 10px;
            border: none;
            margin-top: 15px;
            transition: .3s;
        }

        .btn-daftar:hover {
            background: #e8f1ff;
            color: #123d70;
            transform: translateY(-3px);
        }

        .section-title {
            color: #123d70;
            font-weight: 800;
        }

        .info-card {
            height: 100%;
            background: white;
            border: none;
            border-radius: 17px;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,.06);
            transition: .3s;
        }

        .info-card:hover {
            transform: translateY(-6px);
        }

        .info-icon {
            font-size: 40px;
            color: #1672d4;
            margin-bottom: 18px;
        }

        .info-card h5 {
            font-weight: bold;
            color: #263b53;
        }

        .info-card p {
            color: #6c757d;
            margin-bottom: 0;
            line-height: 1.7;
        }

        .cta-section {
            background: white;
            border-radius: 18px;
            padding: 40px 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,.05);
        }

        .btn-primary {
            background: #1769c2;
            border: none;
        }

        .btn-primary:hover {
            background: #10549e;
        }

        footer {
            background: #123d70;
            color: white;
            padding: 25px 0;
            margin-top: 50px;
        }

        @media (max-width: 768px) {
            .hero {
                min-height: 400px;
            }

            .hero h1 {
                font-size: 32px;
            }

            .hero p {
                font-size: 14px;
            }

            .navbar .nav-link {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <i class="bi bi-mortarboard-fill me-2"></i>
            PPDB SMK PGRI 2
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menuNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="jurusan.php">
                        Jurusan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pendaftaran.php">
                        Pendaftaran
                    </a>
                </li>

                <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                    <a class="btn btn-light btn-sm fw-bold text-primary"
                       href="login_admin.php">
                        Login Admin
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>


<!-- HERO / HALAMAN UTAMA -->
<section class="hero">

    <div class="hero-content">

        <span class="badge bg-light text-primary px-3 py-2">
            Penerimaan Peserta Didik Baru
        </span>

        <h1>
            Selamat Datang di PPDB
            <br>
            SMK PGRI 2 Ponorogo
        </h1>

        <p>
            Wujudkan masa depan dan kembangkan kemampuanmu
            bersama SMK PGRI 2 Ponorogo.
            <br>
            Daftarkan dirimu sekarang melalui formulir pendaftaran online.
        </p>

        <a href="pendaftaran.php" class="btn btn-daftar btn-lg">
            DAFTAR SEKARANG
            <i class="bi bi-arrow-right ms-2"></i>
        </a>

    </div>

</section>


<!-- INFORMASI PPDB -->
<section class="container py-5">

    <div class="text-center mb-4">
        <h2 class="section-title">Informasi PPDB</h2>
        <p class="text-secondary">
            Informasi pendaftaran peserta didik baru.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="info-card">

                <div class="info-icon">
                    <i class="bi bi-laptop"></i>
                </div>

                <h5>Pendaftaran Online</h5>

                <p>
                    Calon siswa dapat mengisi formulir
                    pendaftaran melalui website.
                </p>

            </div>
        </div>


        <div class="col-md-4">
            <div class="info-card">

                <div class="info-icon">
                    <i class="bi bi-file-earmark-check"></i>
                </div>

                <h5>Data Pendaftaran</h5>

                <p>
                    Data pendaftaran akan disimpan
                    ke dalam database sekolah.
                </p>

            </div>
        </div>


        <div class="col-md-4">
            <div class="info-card">

                <div class="info-icon">
                    <i class="bi bi-mortarboard"></i>
                </div>

                <h5>Pilihan Jurusan</h5>

                <p>
                    Calon siswa dapat memilih jurusan yang tersedia
                    sesuai minat dan bakat.
                </p>

            </div>
        </div>

    </div>

</section>


<!-- INFORMASI JURUSAN -->
<section class="container pb-5">

    <div class="cta-section">

        <div class="mb-3">
            <i class="bi bi-book-half text-primary"
               style="font-size:45px;"></i>
        </div>

        <h2 class="section-title">
            Temukan Jurusan Pilihanmu
        </h2>

        <p class="text-secondary mt-3">
            Pilih program keahlian RPL, TKJ, DKV, TPM, TPL, TKR, TSM, atau TAB
            sesuai minat dan bakatmu.
        </p>

        <a href="jurusan.php" class="btn btn-primary px-4 py-2 mt-2">
            Lihat Semua Jurusan
            <i class="bi bi-arrow-right ms-1"></i>
        </a>

    </div>

</section>


<!-- AJAKAN PENDAFTARAN -->
<section class="container pb-4">

    <div class="cta-section">

        <h3 class="section-title">
            Siap Menjadi Bagian dari SMK PGRI 2 Ponorogo?
        </h3>

        <p class="text-secondary mt-3">
            Segera lengkapi formulir pendaftaran dan
            daftarkan dirimu sebagai calon peserta didik baru.
        </p>

        <a href="pendaftaran.php" class="btn btn-primary btn-lg px-4 mt-2">
            Mulai Pendaftaran
            <i class="bi bi-arrow-right ms-2"></i>
        </a>

    </div>

</section>


<!-- FOOTER -->
<footer>
    <div class="container text-center">

        <h5 class="fw-bold">
            PPDB SMK PGRI 2 Ponorogo
        </h5>

        <p class="mb-2">
            Penerimaan Peserta Didik Baru
        </p>

        <small>
            © 2026 PPDB SMK PGRI 2 Ponorogo. Semua Hak Dilindungi.
        </small>

    </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
