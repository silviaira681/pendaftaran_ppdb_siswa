<?php
session_start();
require_once __DIR__ . '/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login_admin.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php');
    exit;
}

$csrf = $_POST['csrf'] ?? '';

if (
    empty($_SESSION['csrf_admin']) ||
    !hash_equals($_SESSION['csrf_admin'], $csrf)
) {
    exit('Permintaan tidak valid. Silakan kembali ke halaman admin.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: admin.php');
    exit;
}

$stmt = $pdo->prepare("DELETE FROM pendaftaran WHERE id = ?");
$stmt->execute([$id]);

header('Location: admin.php');
exit;