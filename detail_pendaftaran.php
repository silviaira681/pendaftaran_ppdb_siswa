
<?php
session_start();
require_once __DIR__ . '/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login_admin.php');
    exit;
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: admin.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM pendaftaran WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    header('Location: admin.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Pendaftar PPDB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: #f1f5fb;
            font-family: Arial, sans-serif;
        }
        .card {
            border: 0;
            border-radius: 15px;
        }
        .judul {
            color: #174675;
            font-weight: bold;
        }
        .label-data {
            color: #77818c;
            font-size: 13px;
            margin-bottom: 5px;
        }
        .isi-data {
            font-weight: 600;
            color: #173b61;
            overflow-wrap: anywhere;
        }
        .data-item {
            padding: 14px;
            border-bottom: 1px solid #edf0f4;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 850px;">
        <div class="card-body p-4 p-md-5">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <h3 class="judul mb-1">
                        <i class="bi bi-person-vcard"></i>
                        Detail Pendaftar
                    </h3>
                    <p class="text-secondary mb-0">Informasi lengkap calon peserta didik.</p>
                </div>
                <span class="badge text-bg-primary">
                    <?= e($data['jurusan']) ?>
                </span>
            </div>

            <div class="row">
                <?php
                $kolom = [
                    'Nomor Pendaftaran' => $data['id'],
                    'Nama Lengkap' => $data['nama_lengkap'],
                    'NISN' => $data['nisn'],
                    'Tempat Lahir' => $data['tempat_lahir'],
                    'Tanggal Lahir' => date('d-m-Y', strtotime($data['tanggal_lahir'])),
                    'Jenis Kelamin' => $data['jenis_kelamin'],
                    'Alamat' => $data['alamat'],
                    'Asal Sekolah' => $data['asal_sekolah'],
                    'Nomor HP' => $data['no_hp'],
                    'Jurusan' => $data['jurusan'],
                    'Tanggal Pendaftaran' => date('d-m-Y H:i', strtotime($data['tanggal_daftar']))
                ];

                foreach ($kolom as $label => $isi):
                ?>
                    <div class="col-md-6 data-item">
                        <div class="label-data"><?= e($label) ?></div>
                        <div class="isi-data"><?= e($isi) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="admin.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>

                <a href="edit_pendaftaran.php?id=<?= (int)$data['id'] ?>" class="btn btn-warning">
                    <i class="bi bi-pencil-square"></i> Edit Data
                </a>

                <button onclick="window.print()" class="btn btn-primary">
                    <i class="bi bi-printer"></i> Cetak Detail
                </button>
            </div>

        </div>
    </div>
</div>

<style>
@media print {
    body { background: white; }
    .btn { display: none !important; }
    .card { box-shadow: none !important; }
}
</style>

</body>
</html>
