
<?php
session_start();
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/jurusan_data.php';

// Cek login admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: login_admin.php');
    exit;
}

// Menghitung jumlah pendaftar
$total = (int) $pdo->query(
    "SELECT COUNT(*) FROM pendaftaran"
)->fetchColumn();

$jumlahJurusan = array_fill_keys(array_keys($jurusanPPDB), 0);
$stmtJumlahJurusan = $pdo->query(
    "SELECT jurusan, COUNT(*) AS jumlah FROM pendaftaran GROUP BY jurusan"
);
foreach ($stmtJumlahJurusan->fetchAll(PDO::FETCH_ASSOC) as $itemJurusan) {
    if (array_key_exists($itemJurusan['jurusan'], $jumlahJurusan)) {
        $jumlahJurusan[$itemJurusan['jurusan']] = (int) $itemJurusan['jumlah'];
    }
}
$totalRPL = $jumlahJurusan['RPL'];
$totalTKJ = $jumlahJurusan['TKJ'];
$warnaJurusan = ['#3478bd', '#c84747', '#8d63b8', '#e58a25', '#16a3a3', '#3977a8', '#789d3e', '#df6e8c'];
$bagianDonut = [];
$batasDonut = 0;
foreach (array_values($jumlahJurusan) as $i => $jumlah) {
    if ($total > 0 && $jumlah > 0) {
        $batasBerikutnya = $batasDonut + ($jumlah / $total * 100);
        $bagianDonut[] = $warnaJurusan[$i] . ' ' . $batasDonut . '% ' . $batasBerikutnya . '%';
        $batasDonut = $batasBerikutnya;
    }
}
$donutGradient = $bagianDonut
    ? 'conic-gradient(' . implode(', ', $bagianDonut) . ')'
    : 'conic-gradient(#dbe3eb 0 100%)';

// Mengambil seluruh data pendaftar
$stmt = $pdo->query(
    "SELECT * FROM pendaftaran ORDER BY tanggal_daftar DESC"
);

$dataPendaftar = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Admin PPDB</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: #f3f6fa;
            font-family: Arial, sans-serif;
            color: #1e293b;
        }

        /* SIDEBAR */
        .sidebar {
            width: 205px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #172126;
            color: white;
            padding: 14px 12px 20px;
            overflow-y: auto;
            z-index: 1000;
        }

        .brand {
            font-size: 13px;
            font-weight: bold;
            margin: 0 -12px 18px;
            padding: 13px 14px;
            background: transparent;
            white-space: normal;
            line-height: 1.4;
            letter-spacing: .4px;
        }

        .school-logo {
            display: block;
            width: 82px;
            height: 94px;
            object-fit: contain;
            margin: 0 auto 8px;
            padding: 4px;
            background: #fff;
            border-radius: 8px;
        }

        .menu {
            display: block;
            color: #dce8f5;
            text-decoration: none;
            padding: 11px 10px;
            border-radius: 7px;
            margin-bottom: 3px;
            font-size: 12px;
            transition: .2s;
        }

        .menu:hover,
        .menu.active {
            background: #263940;
            color: white;
        }

        .menu.active { box-shadow: inset 3px 0 #28c1b8; }

        .menu i {
            margin-right: 12px;
            font-size: 17px;
        }

        /* KONTEN */
        .main {
            margin-left: 205px;
            padding: 0 22px 36px;
        }

        .topbar {
            background: #20aaa4;
            color: white;
            padding: 13px 22px;
            margin: 0 -22px 22px;
            min-height: 58px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .12);
        }

        .topbar h4 { font-weight: 700; }
        .topbar .text-muted { color: rgba(255,255,255,.78) !important; font-size: 12px; }

        /* STATISTIK */
        .stat-card {
            border: 0;
            border-radius: 10px;
            padding: 17px;
            box-shadow: 0 5px 16px rgba(15, 23, 42, .10);
            height: 100%;
            color: white;
            min-height: 100px;
            position: relative;
            overflow: hidden;
        }

        .stat-card h2 { font-size: 25px; margin: 0; }
        .stat-card p { color: rgba(255,255,255,.9) !important; font-size: 12px; }
        .stat-card .stat-icon { background: rgba(0,0,0,.12); color: white; }
        .stat-card.total-card { background: linear-gradient(120deg, #e98719, #f5a623); }
        .stat-card.rpl-card { background: linear-gradient(120deg, #c83c32, #e0524b); }
        .stat-card.tkj-card { background: linear-gradient(120deg, #078eb7, #11b9d4); }
        .stat-card.jurusan-card { background: linear-gradient(120deg, #188d5b, #23b978); }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            background: #eaf2ff;
            color: #245b99;
        }

        /* TABEL */
        .table-card {
            border: 0;
            border-radius: 3px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .table th {
            background: #edf2f7;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        #data-pendaftar {
            scroll-margin-top: 25px;
        }

        .section-title { font-size: 17px; font-weight: 700; margin: 3px 0 14px; }
        .chart-card { background: white; border-radius: 10px; padding: 18px; margin-bottom: 22px; box-shadow: 0 5px 18px rgba(15, 23, 42, .08); height: 100%; }
        .chart-card h5 { font-size: 16px; }
        .chart-area { min-height: 205px; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); align-items: end; gap: 14px; border-bottom: 1px solid #d7dde1; padding: 15px 10px 0; background: repeating-linear-gradient(to bottom, transparent 0, transparent 40px, #edf1f5 41px); }
        .chart-column { width: 100%; text-align: center; color: #52616b; font-size: 11px; }
        .chart-bar { width: 100%; min-height: 4px; border-radius: 6px 6px 0 0; box-shadow: 0 3px 8px rgba(15,23,42,.12); transition: filter .2s; }
        .chart-bar:hover { filter: brightness(1.08); }
        .chart-value { margin-bottom: 6px; font-weight: 700; color: #334155; }
        .chart-area { min-height: 190px; }
        .donut-wrap { min-height: 190px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 14px; }
        .donut-chart { width: 132px; aspect-ratio: 1; border-radius: 50%; position: relative; }
        .donut-chart::after { content: ""; position: absolute; inset: 34px; background: white; border-radius: 50%; }
        .chart-legend { display: flex; gap: 14px; flex-wrap: wrap; justify-content: center; font-size: 11px; color: #52616b; }
        .legend-dot { display: inline-block; width: 9px; height: 9px; border-radius: 2px; margin-right: 4px; }
        .table-card .card-body { padding: 22px !important; }
        .table thead th { color: #334155; font-size: 12px; }
        .table tbody td { font-size: 13px; }
        .form-control { border-color: #dce3eb; padding: 10px 12px; }
        .form-control:focus { border-color: #20aaa4; box-shadow: 0 0 0 .2rem rgba(32,170,164,.15); }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 0 14px 24px;
            }
            .topbar { margin: 0 -14px 18px; padding: 12px 16px; }
            .chart-area { gap: 20px; }
            .row.g-4 { --bs-gutter-x: 1rem; --bs-gutter-y: 1rem; }
        }

        @media(max-width: 480px) {
            .sidebar { padding: 10px 12px; }
            .school-logo { width: 58px; height: 64px; }
            .brand { margin-bottom: 8px; text-align: center; }
            .menu { display: inline-flex; align-items: center; margin: 2px; padding: 9px; }
            .menu i { margin-right: 6px; }
            .section-title { font-size: 16px; }
            .chart-card { padding: 16px; }
            .chart-area { min-height: 175px; }
            .table-card .card-body { padding: 15px !important; }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        PENDAFTARAN SISWA BARU (PPDB)
    </div>

    <img src="assets/logo-smk.webp" alt="Logo SMK PGRI 2 Ponorogo" class="school-logo">

    <a href="admin.php" class="menu active">
        <i class="bi bi-speedometer2"></i>
        Dashboard
    </a>

    <!-- MENU DATA PENDAFTAR -->
    <a href="admin.php#data-pendaftar" class="menu">
        <i class="bi bi-people"></i>
        Data Pendaftar
    </a>

    <a href="laporan.php" class="menu">
        <i class="bi bi-file-earmark-bar-graph"></i>
        Laporan PPDB
    </a>

    <a href="index.php" class="menu">
        <i class="bi bi-globe"></i>
        Website PPDB
    </a>

    <a href="logout_admin.php"
       class="menu"
       onclick="return confirm('Apakah Anda yakin ingin keluar?')">

        <i class="bi bi-box-arrow-right"></i>
        Logout
    </a>

</aside>

<!-- KONTEN UTAMA -->
<main class="main">

    <!-- HEADER -->
    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-2">

        <div>
            <h4 class="mb-1" style="font-size:16px">Pendaftaran Siswa Baru</h4>

            <p class="text-muted mb-0">
                Tahun Pelajaran 2027/2028
            </p>
        </div>

        <span class="badge p-2" style="background:#178c88">
            <i class="bi bi-person-fill"></i>
            Administrator
        </span>

    </div>

    <!-- JUDUL -->
    <div class="section-title">Ringkasan Pendaftaran</div>

    <!-- STATISTIK -->
    <div class="row g-3 mb-4">

        <!-- TOTAL -->
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card total-card">

                <div class="d-flex justify-content-between">

                    <div>
                        <p class="text-muted mb-2">
                            Total Pendaftar
                        </p>

                        <h2 class="fw-bold">
                            <?= $total ?>
                        </h2>
                    </div>

                    <div class="stat-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>

                </div>

            </div>
        </div>

        <!-- RPL -->
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card rpl-card">

                <div class="d-flex justify-content-between">

                    <div>
                        <p class="text-muted mb-2">
                            Jurusan RPL
                        </p>

                        <h2 class="fw-bold">
                            <?= $totalRPL ?>
                        </h2>
                    </div>

                    <div class="stat-icon">
                        <i class="bi bi-code-slash"></i>
                    </div>

                </div>

            </div>
        </div>

        <!-- TKJ -->
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card tkj-card">

                <div class="d-flex justify-content-between">

                    <div>
                        <p class="text-muted mb-2">
                            Jurusan TKJ
                        </p>

                        <h2 class="fw-bold">
                            <?= $totalTKJ ?>
                        </h2>
                    </div>

                    <div class="stat-icon">
                        <i class="bi bi-pc-display"></i>
                    </div>

                </div>

            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="stat-card jurusan-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div><p class="mb-2">Jurusan Tersedia</p><h2 class="fw-bold"><?= count($jurusanPPDB) ?></h2></div>
                    <div class="stat-icon"><i class="bi bi-mortarboard-fill"></i></div>
                </div>
            </div>
        </div>
    </div>

    <?php $skalaGrafik = max(array_merge(array_values($jumlahJurusan), [1])); ?>
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="chart-card">
                <h5 class="fw-bold mb-3"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Jumlah Pendaftar per Jurusan</h5>
                <div class="chart-area" aria-label="Grafik jumlah pendaftar menurut jurusan">
                    <?php foreach ($jumlahJurusan as $kode => $jumlah): ?>
                        <?php $iWarna = array_search($kode, array_keys($jumlahJurusan), true); ?>
                        <div class="chart-column"><div class="chart-value"><?= $jumlah ?></div><div class="chart-bar" style="height:<?= max(4, (int) round(130 * $jumlah / $skalaGrafik)) ?>px;background:<?= $warnaJurusan[$iWarna] ?>"></div><?= htmlspecialchars($kode) ?></div>
                    <?php endforeach; ?>
                </div>
                <div class="chart-legend mt-3">
                    <?php foreach (array_keys($jumlahJurusan) as $iWarna => $kode): ?>
                        <span><i class="legend-dot" style="background:<?= $warnaJurusan[$iWarna] ?>"></i><?= htmlspecialchars($kode) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="chart-card">
                <h5 class="fw-bold mb-3"><i class="bi bi-pie-chart-fill text-primary me-2"></i>Komposisi Pendaftar</h5>
                <div class="donut-wrap">
                    <div class="donut-chart" style="background:<?= htmlspecialchars($donutGradient, ENT_QUOTES) ?>" role="img" aria-label="Komposisi pendaftar menurut jurusan"></div>
                    <div class="chart-legend">
                        <?php foreach ($jumlahJurusan as $kode => $jumlah): ?>
                            <?php $iWarna = array_search($kode, array_keys($jumlahJurusan), true); ?>
                            <span><i class="legend-dot" style="background:<?= $warnaJurusan[$iWarna] ?>"></i><?= htmlspecialchars($kode) ?> (<?= $jumlah ?>)</span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- DATA PENDAFTAR -->
    <div class="card table-card" id="data-pendaftar">

        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                <div>
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-people-fill text-primary"></i>
                        Data Pendaftar
                    </h5>

                    <p class="text-muted mb-0">
                        Daftar calon peserta didik baru.
                    </p>
                </div>

                <a href="laporan.php" class="btn btn-primary">
                    <i class="bi bi-file-earmark-pdf"></i>
                    Lihat Laporan
                </a>

            </div>

            <!-- PENCARIAN -->
            <div class="mb-3">

                <input
                    type="text"
                    id="cariData"
                    class="form-control"
                    placeholder="Cari nama, NISN, atau jurusan..."
                >

            </div>

            <!-- TABEL -->
            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle"
                       id="tabelPendaftar">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Lengkap</th>
                            <th>NISN</th>
                            <th>Asal Sekolah</th>
                            <th>Jurusan</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($dataPendaftar): ?>

                        <?php foreach ($dataPendaftar as $i => $row): ?>

                            <tr>

                                <td>
                                    <?= $i + 1 ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['nama_lengkap']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['nisn']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['asal_sekolah']) ?>
                                </td>

                                <td>

                                    <span class="badge <?= $row['jurusan'] === 'RPL' ? 'bg-primary' : 'bg-success' ?>">
                                        <?= htmlspecialchars($row['jurusan']) ?>
                                    </span>

                                </td>

                                <td>
                                    <?= htmlspecialchars($row['tanggal_daftar']) ?>
                                </td>

                                <td class="text-nowrap">

                                    <!-- DETAIL -->
                                    <a href="detail_pendaftaran.php?id=<?= (int)$row['id'] ?>"
                                       class="btn btn-sm btn-info text-white"
                                       title="Detail">

                                        <i class="bi bi-eye"></i>

                                    </a>

                                    <!-- EDIT -->
                                    <a href="edit_pendaftaran.php?id=<?= (int)$row['id'] ?>"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">

                                        <i class="bi bi-pencil"></i>

                                    </a>

                                    <!-- HAPUS -->
                                    <a href="hapus_pendaftaran.php?id=<?= (int)$row['id'] ?>"
                                       class="btn btn-sm btn-danger"
                                       title="Hapus"
                                       onclick="return confirm('Yakin ingin menghapus data ini?')">

                                        <i class="bi bi-trash"></i>

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Belum ada data pendaftar.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</main>

<!-- JAVASCRIPT PENCARIAN -->
<script>

document.getElementById('cariData').addEventListener('keyup', function () {

    const kataKunci = this.value.toLowerCase();

    const baris = document.querySelectorAll(
        '#tabelPendaftar tbody tr'
    );

    baris.forEach(function (tr) {

        const isiBaris = tr.textContent.toLowerCase();

        tr.style.display = isiBaris.includes(kataKunci)
            ? ''
            : 'none';

    });

});

</script>

</body>
</html>
