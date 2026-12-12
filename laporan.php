
<?php
session_start();
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/jurusan_data.php';

// Cek login admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: login_admin.php');
    exit;
}

// Ambil filter jurusan
$jurusan = $_GET['jurusan'] ?? 'Semua';

if ($jurusan !== 'Semua' && !array_key_exists($jurusan, $jurusanPPDB)) {
    $jurusan = 'Semua';
}

// Ambil data pendaftar
if ($jurusan === 'Semua') {
    $stmt = $pdo->query("
        SELECT * FROM pendaftaran
        ORDER BY tanggal_daftar DESC
    ");
} else {
    $stmt = $pdo->prepare("
        SELECT * FROM pendaftaran
        WHERE jurusan = ?
        ORDER BY tanggal_daftar DESC
    ");
    $stmt->execute([$jurusan]);
}

$dataPendaftar = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = count($dataPendaftar);

// Ambil logo dan ubah menjadi Base64
$logoPath = __DIR__ . '/assets/logo-smk.webp';
$logoBase64 = '';

if (file_exists($logoPath)) {
    $logoBase64 = 'data:image/webp;base64,' .
        base64_encode(file_get_contents($logoPath));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan PPDB - SMK PGRI 2 Ponorogo</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 32px 20px;
            background: #f3f6fb;
            font-family: Arial, sans-serif;
            color: #243247;
        }

        .container {
            max-width: 1180px;
            margin: auto;
            padding: 32px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 12px 36px rgba(28, 48, 74, .09);
        }

        /* KOP SEKOLAH */
        .kop {
            display: flex;
            align-items: center;
            position: relative;
            justify-content: center;
            gap: 20px;
            padding: 8px 0 20px;
            border-bottom: 5px double #1d3552;
            margin-bottom: 28px;
        }

        .logo {
            position: absolute;
            left: 12px;
            top: 50%;
            width: 92px;
            height: 105px;
            object-fit: contain;
            flex-shrink: 0;
            transform: translateY(-50%);
        }

        .kop-text {
            flex: 1;
            text-align: center;
            padding: 0 115px;
            color: #173b61;
        }

        .kop-text h2 {
            font-size: 27px;
            margin: 0 0 8px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .kop-text h3 {
            font-size: 15px;
            font-weight: normal;
            margin: 0;
            letter-spacing: .35px;
        }

        .judul-laporan {
            text-align: center;
            margin: 28px 0 24px;
        }

        .judul-laporan h3 {
            margin: 0 0 8px;
            text-transform: uppercase;
            color: #173b61;
            letter-spacing: .3px;
        }

        .judul-laporan p {
            margin: 0;
            color: #475569;
            font-size: 14px;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
            padding: 14px;
            background: #f7f9fc;
            border: 1px solid #e6ebf2;
            border-radius: 10px;
        }

        .filter {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
            font-size: 14px;
            font-weight: 600;
        }

        select {
            padding: 10px 34px 10px 12px;
            border: 1px solid #d4dce7;
            border-radius: 7px;
            background: white;
            color: #243247;
            min-width: 160px;
            outline-color: #1d9a9a;
        }

        .btn {
            display: inline-block;
            padding: 10px 14px;
            border: none;
            border-radius: 7px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: transform .15s ease, filter .15s ease;
        }

        .btn:hover {
            color: white;
            filter: brightness(.94);
            transform: translateY(-1px);
        }

        .btn-filter {
            background: #334d68;
        }

        .btn-pdf {
            background: #d94747;
        }

        .btn-print {
            background: #2877c7;
        }

        .btn-back {
            background: #64748b;
        }

        .toolbar > div:last-child {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .total {
            display: inline-block;
            margin: 0 0 14px;
            padding: 9px 13px;
            border-radius: 7px;
            background: #eaf4f7;
            color: #17536b;
            font-weight: bold;
            font-size: 14px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 13px;
            overflow: hidden;
            border: 1px solid #dbe3ec;
            border-radius: 9px;
        }

        th, td {
            border-right: 1px solid #e1e7ef;
            border-bottom: 1px solid #e1e7ef;
            padding: 11px 9px;
            text-align: left;
        }

        th:last-child, td:last-child { border-right: 0; }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody tr:hover { background: #f0f7fb; }

        th {
            background: #eaf0f6;
            text-align: center;
            color: #263f5b;
            font-size: 12px;
            letter-spacing: .2px;
        }

        td:first-child,
        td:nth-child(2),
        td:nth-child(3),
        td:nth-child(6),
        td:nth-child(7) {
            text-align: center;
        }

        .ttd {
            width: 260px;
            margin: 42px 20px 0 auto;
            text-align: center;
            line-height: 1.6;
            color: #334155;
        }

        .ttd .nama {
            margin-top: 65px;
            font-weight: bold;
            text-decoration: underline;
        }

        .peringatan {
            padding: 13px 15px;
            margin-bottom: 15px;
            border-radius: 6px;
            background: #fee2e2;
            color: #991b1b;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .container {
                max-width: none;
                padding: 0;
                box-shadow: none;
                border-radius: 0;
            }

            .toolbar {
                display: none;
            }

            .kop {
                break-inside: avoid;
            }

            table {
                font-size: 10px;
            }

            th, td {
                padding: 7px 5px;
            }
        }

        @media (max-width: 600px) {
            body {
                padding: 10px;
            }

            .container {
                padding: 18px 14px;
                border-radius: 12px;
            }

            .kop {
                min-height: 88px;
                padding-bottom: 14px;
            }

            .logo {
                left: 0;
                top: 50%;
                width: 58px;
                height: 70px;
            }

            .kop-text {
                padding: 0 0 0 58px;
            }

            .kop-text h2 {
                font-size: 17px;
            }

            .kop-text h3 {
                font-size: 11px;
            }

            .toolbar, .filter, .toolbar > div:last-child {
                align-items: stretch;
                flex-direction: column;
            }

            .filter select, .filter .btn, .toolbar > div:last-child .btn {
                width: 100%;
                text-align: center;
            }

            .ttd {
                width: 100%;
                margin-right: 0;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- KOP SEKOLAH -->
    <div class="kop">

        <?php if ($logoBase64 !== ''): ?>
            <img
                src="<?= $logoBase64 ?>"
                alt="Logo SMK PGRI 2 Ponorogo"
                class="logo"
            >
        <?php else: ?>
            <div class="logo">
                Logo belum ditemukan
            </div>
        <?php endif; ?>

        <div class="kop-text">
            <h2>SMK PGRI 2 PONOROGO</h2>
            <h3>LAPORAN PENERIMAAN PESERTA DIDIK BARU</h3>
        </div>

    </div>

    <?php if ($logoBase64 === ''): ?>
        <div class="peringatan">
            Logo belum ditemukan. Simpan file logo dengan nama
            <strong>logo-smk.webp</strong> di dalam folder
            <strong>assets</strong>.
        </div>
    <?php endif; ?>

    <!-- JUDUL LAPORAN -->
    <div class="judul-laporan">
        <h3>Laporan Data Pendaftar PPDB</h3>

        <p>
            Jurusan:
            <strong><?= htmlspecialchars($jurusan) ?></strong>
        </p>
    </div>

    <!-- FILTER DAN TOMBOL -->
    <div class="toolbar">

        <form method="GET" class="filter">

            <label for="jurusan">Filter Jurusan:</label>

            <select name="jurusan" id="jurusan">
                <option value="Semua"
                    <?= $jurusan === 'Semua' ? 'selected' : '' ?>>
                    Semua Jurusan
                </option>

                <?php foreach ($jurusanPPDB as $kode => $jurusanItem): ?>
                    <option value="<?= htmlspecialchars($kode) ?>" <?= $jurusan === $kode ? 'selected' : '' ?>>
                        <?= htmlspecialchars($kode . ' - ' . $jurusanItem['nama']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn btn-filter">
                Tampilkan
            </button>

        </form>

        <div>
            <a
                href="export_pdf.php?jurusan=<?= urlencode($jurusan) ?>"
                class="btn btn-pdf">
                Download PDF
            </a>

            <button
                onclick="window.print()"
                class="btn btn-print">
                Cetak Laporan
            </button>

            <a href="admin.php" class="btn btn-back">
                Kembali
            </a>
        </div>

    </div>

    <!-- JUMLAH PENDAFTAR -->
    <div class="total">
        Total Pendaftar: <?= $total ?> orang
    </div>

    <!-- TABEL DATA -->
    <div class="table-wrap">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>NISN</th>
                    <th>Asal Sekolah</th>
                    <th>No. HP</th>
                    <th>Jurusan</th>
                    <th>Tanggal Daftar</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($total > 0): ?>

                    <?php foreach ($dataPendaftar as $i => $row): ?>

                        <tr>
                            <td><?= $i + 1 ?></td>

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
                                <?= htmlspecialchars($row['no_hp']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['jurusan']) ?>
                            </td>

                            <td>
                                <?= !empty($row['tanggal_daftar'])
                                    ? date(
                                        'd-m-Y',
                                        strtotime($row['tanggal_daftar'])
                                    )
                                    : '-' ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" style="text-align:center;padding:20px">
                            Belum ada data pendaftar.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

    <!-- TANDA TANGAN -->
    <div class="ttd">

        <p>Ponorogo, <?= date('d F Y') ?></p>

        <p>Mengetahui,</p>

        <p>Panitia PPDB</p>

        <p class="nama">
            ________________________
        </p>

    </div>

</div>

</body>
</html>
