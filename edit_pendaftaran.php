
<?php
session_start();
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/jurusan_data.php';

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

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $nisn = trim($_POST['nisn'] ?? '');
    $tempat = trim($_POST['tempat_lahir'] ?? '');
    $tanggal = $_POST['tanggal_lahir'] ?? '';
    $gender = $_POST['jenis_kelamin'] ?? '';
    $alamat = trim($_POST['alamat'] ?? '');
    $sekolah = trim($_POST['asal_sekolah'] ?? '');
    $hp = trim($_POST['no_hp'] ?? '');
    $jurusan = $_POST['jurusan'] ?? '';

    $tanggalValid = false;
    if ($tanggal !== '') {
        $tanggalObj = DateTime::createFromFormat('Y-m-d', $tanggal);
        $tanggalValid = $tanggalObj && $tanggalObj->format('Y-m-d') === $tanggal;
    }

    if (
        $nama === '' || $tempat === '' || !$tanggalValid ||
        $alamat === '' || $sekolah === '' ||
        !preg_match('/^[0-9]{10}$/', $nisn) ||
        !preg_match('/^[0-9]{10,15}$/', $hp) ||
        !in_array($gender, ['Laki-laki', 'Perempuan'], true) ||
        !array_key_exists($jurusan, $jurusanPPDB)
    ) {
        $error = 'Periksa kembali data. Pastikan semua kolom terisi dan formatnya benar.';
    } else {
        $cek = $pdo->prepare(
            "SELECT id FROM pendaftaran WHERE nisn = ? AND id != ?"
        );
        $cek->execute([$nisn, $id]);

        if ($cek->fetch()) {
            $error = 'NISN sudah digunakan oleh pendaftar lain.';
        } else {
            $update = $pdo->prepare("
                UPDATE pendaftaran SET
                    nama_lengkap = ?,
                    nisn = ?,
                    tempat_lahir = ?,
                    tanggal_lahir = ?,
                    jenis_kelamin = ?,
                    alamat = ?,
                    asal_sekolah = ?,
                    no_hp = ?,
                    jurusan = ?
                WHERE id = ?
            ");

            $update->execute([
                $nama, $nisn, $tempat, $tanggal,
                $gender, $alamat, $sekolah, $hp,
                $jurusan, $id
            ]);

            header('Location: detail_pendaftaran.php?id=' . $id);
            exit;
        }
    }

    $data = [
        'nama_lengkap' => $nama,
        'nisn' => $nisn,
        'tempat_lahir' => $tempat,
        'tanggal_lahir' => $tanggal,
        'jenis_kelamin' => $gender,
        'alamat' => $alamat,
        'asal_sekolah' => $sekolah,
        'no_hp' => $hp,
        'jurusan' => $jurusan
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Pendaftar PPDB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        label {
            font-weight: 600;
            margin-bottom: 7px;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 800px;">
        <div class="card-body p-4 p-md-5">

            <h3 class="judul mb-2">
                <i class="bi bi-pencil-square"></i> Edit Data Pendaftar
            </h3>
            <p class="text-secondary mb-4">Perbarui informasi calon peserta didik.</p>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="POST" onsubmit="return validasiEdit()">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control"
                               value="<?= e($data['nama_lengkap']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label>NISN</label>
                        <input type="text" name="nisn" id="nisn" class="form-control"
                               maxlength="10" inputmode="numeric"
                               value="<?= e($data['nisn']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control"
                               value="<?= e($data['tempat_lahir']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control"
                               value="<?= e($data['tanggal_lahir']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="Laki-laki" <?= $data['jenis_kelamin'] === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="Perempuan" <?= $data['jenis_kelamin'] === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label>Asal Sekolah</label>
                        <input type="text" name="asal_sekolah" class="form-control"
                               value="<?= e($data['asal_sekolah']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label>Nomor HP</label>
                        <input type="tel" name="no_hp" class="form-control"
                               value="<?= e($data['no_hp']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label>Jurusan</label>
                        <select name="jurusan" class="form-select" required>
                            <?php foreach ($jurusanPPDB as $kode => $jurusanItem): ?>
                                <option value="<?= e($kode) ?>" <?= $data['jurusan'] === $kode ? 'selected' : '' ?>>
                                    <?= e($jurusanItem['nama'] . ' (' . $kode . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3" required><?= e($data['alamat']) ?></textarea>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">
                    <a href="detail_pendaftaran.php?id=<?= (int)$id ?>" class="btn btn-secondary">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
function validasiEdit() {
    const nisn = document.getElementById('nisn').value.trim();

    if (!/^[0-9]{10}$/.test(nisn)) {
        alert('NISN harus terdiri dari 10 angka.');
        return false;
    }

    return confirm('Simpan perubahan data pendaftar?');
}
</script>

</body>
</html>
