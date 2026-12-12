
<?php
session_start();
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/jurusan_data.php';

$error = '';
$nilai = [
    'nama_lengkap' => '',
    'nisn' => '',
    'tempat_lahir' => '',
    'tanggal_lahir' => '',
    'jenis_kelamin' => '',
    'alamat' => '',
    'asal_sekolah' => '',
    'no_hp' => '',
    'jurusan' => $_GET['jurusan'] ?? ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($nilai as $key => $value) {
        $nilai[$key] = trim($_POST[$key] ?? '');
    }

    $wajib = [
        'nama_lengkap', 'nisn', 'tempat_lahir', 'tanggal_lahir',
        'jenis_kelamin', 'alamat', 'asal_sekolah', 'no_hp', 'jurusan'
    ];

    foreach ($wajib as $field) {
        if ($nilai[$field] === '') {
            $error = 'Semua kolom wajib diisi.';
            break;
        }
    }

    if ($error === '' && !preg_match('/^[0-9]{10}$/', $nilai['nisn'])) {
        $error = 'NISN harus terdiri dari 10 angka.';
    }

    if ($error === '' && !preg_match('/^[0-9]{10,15}$/', $nilai['no_hp'])) {
        $error = 'Nomor HP harus terdiri dari 10 sampai 15 angka.';
    }

    if ($error === '' && !in_array($nilai['jenis_kelamin'], ['Laki-laki', 'Perempuan'], true)) {
        $error = 'Jenis kelamin tidak valid.';
    }

    if ($error === '' && !array_key_exists($nilai['jurusan'], $jurusanPPDB)) {
        $error = 'Silakan pilih jurusan yang tersedia.';
    }

    if ($error === '' && !checkdate(
        (int) date('m', strtotime($nilai['tanggal_lahir'])),
        (int) date('d', strtotime($nilai['tanggal_lahir'])),
        (int) date('Y', strtotime($nilai['tanggal_lahir']))
    )) {
        $error = 'Tanggal lahir tidak valid.';
    }

    if ($error === '') {
        try {
            $cek = $pdo->prepare("SELECT id FROM pendaftaran WHERE nisn = ?");
            $cek->execute([$nilai['nisn']]);

            if ($cek->fetch()) {
                $error = 'NISN tersebut sudah pernah didaftarkan.';
            } else {
                $sql = "INSERT INTO pendaftaran
                    (nama_lengkap, nisn, tempat_lahir, tanggal_lahir,
                     jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $nilai['nama_lengkap'],
                    $nilai['nisn'],
                    $nilai['tempat_lahir'],
                    $nilai['tanggal_lahir'],
                    $nilai['jenis_kelamin'],
                    $nilai['alamat'],
                    $nilai['asal_sekolah'],
                    $nilai['no_hp'],
                    $nilai['jurusan']
                ]);

                $_SESSION['pendaftaran'] = [
                    'id' => $pdo->lastInsertId(),
                    'nama' => $nilai['nama_lengkap'],
                    'nisn' => $nilai['nisn'],
                    'jurusan' => $nilai['jurusan']
                ];

                header('Location: hasil.php');
                exit;
            }
        } catch (PDOException $e) {
            $error = 'Pendaftaran gagal disimpan. Periksa koneksi dan struktur database.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran - PPDB SMK PGRI 2 Ponorogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f3f6fc; font-family: Arial, sans-serif; }
        .navbar { background: #123d70; }
        .page-header {
            background: linear-gradient(120deg, #16477f, #287dcc);
            color: white; padding: 45px 20px; text-align: center;
        }
        .form-card {
            border: 0; border-radius: 18px;
            box-shadow: 0 8px 28px rgba(0,0,0,.07);
        }
        .form-label { font-weight: 600; color: #263b53; }
        .form-control, .form-select { padding: 11px 13px; border-radius: 9px; }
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
                <a class="nav-link" href="jurusan.php">Jurusan</a>
                <a class="nav-link active" href="pendaftaran.php">Pendaftaran</a>
                <a class="btn btn-light btn-sm ms-lg-3 mt-2 mt-lg-0" href="login_admin.php">Login Admin</a>
            </div>
        </div>
    </div>
</nav>

<section class="page-header">
    <div class="container">
        <span class="badge bg-light text-primary p-2 mb-3">PPDB Online</span>
        <h1 class="fw-bold">Formulir Pendaftaran</h1>
        <p class="mb-0">Lengkapi data diri calon peserta didik dengan benar.</p>
    </div>
</section>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card form-card">
                <div class="card-body p-4 p-md-5">
                    <div class="mb-4">
                        <h3 class="fw-bold" style="color:#123d70">Data Calon Peserta Didik</h3>
                        <p class="text-secondary">Kolom bertanda * wajib diisi.</p>
                    </div>

                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-circle me-2"></i>
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" id="formPendaftaran" onsubmit="return validasiForm(event)">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap *</label>
                                <input type="text" name="nama_lengkap" id="nama_lengkap"
                                    class="form-control" required maxlength="100"
                                    value="<?= htmlspecialchars($nilai['nama_lengkap']) ?>"
                                    oninput="cekNama()">
                                <small id="pesanNama" class="text-secondary">Masukkan nama lengkap.</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">NISN *</label>
                                <input type="text" name="nisn" id="nisn" class="form-control"
                                    required maxlength="10" inputmode="numeric"
                                    value="<?= htmlspecialchars($nilai['nisn']) ?>"
                                    onkeyup="cekNisn()">
                                <small id="pesanNisn" class="text-secondary">NISN terdiri dari 10 angka.</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tempat Lahir *</label>
                                <input type="text" name="tempat_lahir" class="form-control"
                                    required maxlength="50"
                                    value="<?= htmlspecialchars($nilai['tempat_lahir']) ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tanggal Lahir *</label>
                                <input type="date" name="tanggal_lahir" class="form-control"
                                    required max="<?= date('Y-m-d') ?>"
                                    value="<?= htmlspecialchars($nilai['tanggal_lahir']) ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label d-block">Jenis Kelamin *</label>
                                <div class="form-check form-check-inline mt-2">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin"
                                        id="laki" value="Laki-laki"
                                        <?= $nilai['jenis_kelamin'] === 'Laki-laki' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="laki">Laki-laki</label>
                                </div>
                                <div class="form-check form-check-inline mt-2">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin"
                                        id="perempuan" value="Perempuan"
                                        <?= $nilai['jenis_kelamin'] === 'Perempuan' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="perempuan">Perempuan</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Nomor HP *</label>
                                <input type="tel" name="no_hp" id="no_hp" class="form-control"
                                    required maxlength="15" inputmode="numeric"
                                    value="<?= htmlspecialchars($nilai['no_hp']) ?>"
                                    oninput="cekHp()">
                                <small id="pesanHp" class="text-secondary">Masukkan 10–15 angka.</small>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Alamat Lengkap *</label>
                                <textarea name="alamat" class="form-control" rows="3"
                                    required><?= htmlspecialchars($nilai['alamat']) ?></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Asal Sekolah *</label>
                                <input type="text" name="asal_sekolah" class="form-control"
                                    required maxlength="100"
                                    value="<?= htmlspecialchars($nilai['asal_sekolah']) ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Pilihan Jurusan *</label>
                                <select name="jurusan" id="jurusan" class="form-select" required
                                    onchange="cekJurusan()">
                                    <option value="">-- Pilih Jurusan --</option>
                                    <?php foreach ($jurusanPPDB as $kode => $jurusanItem): ?>
                                        <option value="<?= htmlspecialchars($kode) ?>" <?= $nilai['jurusan'] === $kode ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($jurusanItem['nama'] . ' (' . $kode . ')') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small id="pesanJurusan" class="text-secondary"></small>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <a href="index.php" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="button" class="btn btn-primary px-4"
                                onclick="tampilkanKonfirmasi()">
                                Periksa Data <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>

                        <!-- Modal konfirmasi -->
                        <div class="modal fade" id="modalKonfirmasi" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Konfirmasi Pendaftaran</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Pastikan data berikut sudah benar sebelum dikirim.</p>
                                        <div id="ringkasanData" class="small"></div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                            Periksa Kembali
                                        </button>
                                        <button type="submit" class="btn btn-primary" id="tombolKirim">
                                            Ya, Kirim Pendaftaran
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<footer class="py-4 text-center">
    <div class="container">
        <p class="mb-0">© 2026 PPDB SMK PGRI 2 Ponorogo</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function cekNama() {
    const nama = document.getElementById('nama_lengkap').value.trim();
    document.getElementById('pesanNama').textContent =
        nama.length >= 3 ? 'Nama sudah diisi.' : 'Nama minimal 3 karakter.';
}

function cekNisn() {
    const nisn = document.getElementById('nisn').value;
    document.getElementById('pesanNisn').textContent =
        /^[0-9]{10}$/.test(nisn) ? 'NISN valid.' : 'NISN harus 10 angka.';
}

function cekHp() {
    const hp = document.getElementById('no_hp').value;
    document.getElementById('pesanHp').textContent =
        /^[0-9]{10,15}$/.test(hp) ? 'Nomor HP valid.' : 'Nomor HP harus 10–15 angka.';
}

function cekJurusan() {
    const jurusan = document.getElementById('jurusan').value;
    document.getElementById('pesanJurusan').textContent =
        jurusan ? 'Pilihan jurusan: ' + jurusan : 'Silakan pilih jurusan.';
}

function validasiForm(event) {
    const form = document.getElementById('formPendaftaran');

    if (!form.checkValidity()) {
        event.preventDefault();
        form.reportValidity();
        return false;
    }

    if (!/^[0-9]{10}$/.test(document.getElementById('nisn').value)) {
        event.preventDefault();
        alert('NISN harus terdiri dari 10 angka.');
        return false;
    }

    if (!/^[0-9]{10,15}$/.test(document.getElementById('no_hp').value)) {
        event.preventDefault();
        alert('Nomor HP harus terdiri dari 10 sampai 15 angka.');
        return false;
    }

    return true;
}

function tampilkanKonfirmasi() {
    const form = document.getElementById('formPendaftaran');

    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    if (!/^[0-9]{10}$/.test(document.getElementById('nisn').value)) {
        alert('NISN harus terdiri dari 10 angka.');
        return;
    }

    if (!/^[0-9]{10,15}$/.test(document.getElementById('no_hp').value)) {
        alert('Nomor HP harus terdiri dari 10 sampai 15 angka.');
        return;
    }

    const data = new FormData(form);
    const label = {
        nama_lengkap: 'Nama Lengkap',
        nisn: 'NISN',
        tempat_lahir: 'Tempat Lahir',
        tanggal_lahir: 'Tanggal Lahir',
        jenis_kelamin: 'Jenis Kelamin',
        alamat: 'Alamat',
        asal_sekolah: 'Asal Sekolah',
        no_hp: 'Nomor HP',
        jurusan: 'Jurusan'
    };

    let html = '<table class="table table-sm table-bordered">';
    const namaJurusan = <?= json_encode(array_map(static fn($item) => $item['nama'], $jurusanPPDB), JSON_UNESCAPED_UNICODE) ?>;

    for (const [key, nama] of Object.entries(label)) {
        let value = data.get(key) || '-';
        if (key === 'jurusan') {
            value = namaJurusan[value] ? `${namaJurusan[value]} (${value})` : '-';
        }
        html += `<tr><th style="width:38%">${nama}</th><td>${escapeHtml(value)}</td></tr>`;
    }
    html += '</table>';

    document.getElementById('ringkasanData').innerHTML = html;
    const modal = new bootstrap.Modal(document.getElementById('modalKonfirmasi'));
    modal.show();
}

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, function(char) {
        return {
            '&': '&amp;', '<': '&lt;', '>': '&gt;',
            '"': '&quot;', "'": '&#039;'
        }[char];
    });
}
</script>
</body>
</html>
