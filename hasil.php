
<?php
session_start();

if (!isset($_SESSION['pendaftaran'])) {
    header('Location: index.php');
    exit;
}

$data = $_SESSION['pendaftaran'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Berhasil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow mx-auto" style="max-width:600px">
        <div class="card-body text-center p-4">
            <h2 class="text-success">Pendaftaran Berhasil!</h2>
            <p>Terima kasih telah melakukan pendaftaran PPDB.</p>

            <hr>

            <p><strong>Nomor Pendaftaran:</strong><br>
                <?= htmlspecialchars($data['id']) ?></p>

            <p><strong>Nama Lengkap:</strong><br>
                <?= htmlspecialchars($data['nama']) ?></p>

            <p><strong>NISN:</strong><br>
                <?= htmlspecialchars($data['nisn']) ?></p>

            <p><strong>Jurusan:</strong><br>
                <?= htmlspecialchars($data['jurusan']) ?></p>

            <a href="index.php" class="btn btn-primary mt-3">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>

</body>
</html>
