<?php
session_start();
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/jurusan_data.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login_admin.php');
    exit;
}

$jurusan = $_GET['jurusan'] ?? 'Semua';

if ($jurusan !== 'Semua' && !array_key_exists($jurusan, $jurusanPPDB)) {
    $jurusan = 'Semua';
}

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

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$logoPath = __DIR__ . '/assets/logo-smk.jpg';

if (!file_exists($logoPath)) {
    die('Logo tidak ditemukan. Pastikan file berada di folder assets/logo-smk.jpg');
}

$logoInfo = getimagesize($logoPath);

if (!$logoInfo || $logoInfo['mime'] !== 'image/jpeg') {
    die('File logo harus berupa JPG.');
}

$logoData = file_get_contents($logoPath);
$logoWidth = $logoInfo[0];
$logoHeight = $logoInfo[1];

function pdfText($text)
{
    $text = (string) $text;

    if (function_exists('iconv')) {
        $converted = iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);

        if ($converted !== false) {
            $text = $converted;
        }
    }

    return str_replace(
        ['\\', '(', ')', "\r", "\n"],
        ['\\\\', '\\(', '\\)', '', ' '],
        $text
    );
}

function tulisTeks($x, $y, $ukuran, $teks)
{
    return "BT /F1 $ukuran Tf $x $y Td (" .
        pdfText($teks) .
        ") Tj ET\n";
}

function garis($x1, $y1, $x2, $y2)
{
    return "$x1 $y1 m $x2 $y2 l S\n";
}

function potongTeks($teks, $panjang)
{
    $teks = trim((string) $teks);

    if (function_exists('iconv')) {
        $teks = iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $teks);
    }

    return substr($teks, 0, $panjang);
}

$jumlahPerHalaman = 22;
$kelompokData = array_chunk($data, $jumlahPerHalaman);

if (count($kelompokData) === 0) {
    $kelompokData = [[]];
}

$objects = [];

/* Objek dasar PDF */
$objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';

$objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';

/* Objek gambar logo */
$objects[4] =
    "<< /Type /XObject /Subtype /Image" .
    " /Width $logoWidth" .
    " /Height $logoHeight" .
    " /ColorSpace /DeviceRGB" .
    " /BitsPerComponent 8" .
    " /Filter /DCTDecode" .
    " /Length " . strlen($logoData) .
    " >>\nstream\n" .
    $logoData .
    "\nendstream";

$daftarHalaman = [];

foreach ($kelompokData as $nomorHalaman => $barisData) {

    $pageId = 5 + ($nomorHalaman * 2);
    $contentId = $pageId + 1;

    $daftarHalaman[] = "$pageId 0 R";

    $content = '';

    /* Kop laporan */
    $content .= "q\n";
    $content .= "55 0 0 65 55 505 cm\n";
    $content .= "/Im1 Do\n";
    $content .= "Q\n";

    $content .= tulisTeks(320, 560, 17, 'SMK PGRI 2 PONOROGO');
    $content .= tulisTeks(284, 538, 12, 'LAPORAN PENERIMAAN PESERTA DIDIK BARU');

    $content .= garis(30, 495, 812, 495);
    $content .= garis(30, 491, 812, 491);

    /* Judul laporan */
    $content .= tulisTeks(300, 470, 13, 'LAPORAN DATA PENDAFTAR');
    $content .= tulisTeks(35, 450, 10, 'Jurusan: ' . $jurusan);
    $content .= tulisTeks(650, 450, 10, 'Halaman: ' . ($nomorHalaman + 1));

    /* Header tabel */
    $content .= "0.85 g\n";
    $content .= "30 425 782 20 re f\n";
    $content .= "0 g\n";

    $content .= tulisTeks(37, 432, 8, 'No');
    $content .= tulisTeks(70, 432, 8, 'Nama Lengkap');
    $content .= tulisTeks(215, 432, 8, 'NISN');
    $content .= tulisTeks(285, 432, 8, 'Asal Sekolah');
    $content .= tulisTeks(455, 432, 8, 'No. HP');
    $content .= tulisTeks(555, 432, 8, 'Jurusan');
    $content .= tulisTeks(635, 432, 8, 'Tanggal Daftar');

    $content .= garis(30, 425, 812, 425);

    /* Isi tabel */
    $y = 408;
    $nomor = ($nomorHalaman * $jumlahPerHalaman) + 1;

    foreach ($barisData as $row) {

        $content .= tulisTeks(37, $y, 8, $nomor);
        $content .= tulisTeks(70, $y, 8, potongTeks($row['nama_lengkap'], 23));
        $content .= tulisTeks(215, $y, 8, potongTeks($row['nisn'], 15));
        $content .= tulisTeks(285, $y, 8, potongTeks($row['asal_sekolah'], 27));
        $content .= tulisTeks(455, $y, 8, potongTeks($row['no_hp'], 17));
        $content .= tulisTeks(555, $y, 8, potongTeks($row['jurusan'], 10));

        $tanggal = !empty($row['tanggal_daftar'])
            ? date('d-m-Y', strtotime($row['tanggal_daftar']))
            : '-';

        $content .= tulisTeks(635, $y, 8, $tanggal);

        $content .= garis(30, $y - 5, 812, $y - 5);

        $y -= 17;
        $nomor++;
    }

    /* Informasi jumlah data */
    $content .= tulisTeks(
        35,
        35,
        10,
        'Total pendaftar: ' . count($data) . ' orang'
    );

    $content .= tulisTeks(610, 75, 9, 'Ponorogo, ' . date('d-m-Y'));
    $content .= tulisTeks(625, 58, 9, 'Panitia PPDB');

    /* Nomor halaman */
    $content .= tulisTeks(
        390,
        20,
        8,
        'SMK PGRI 2 PONOROGO'
    );

    /* Objek halaman */
    $objects[$pageId] =
        "<< /Type /Page" .
        " /Parent 2 0 R" .
        " /MediaBox [0 0 842 595]" .
        " /Resources << /Font << /F1 3 0 R >>" .
        " /XObject << /Im1 4 0 R >> >>" .
        " /Contents $contentId 0 R >>";

    /* Objek isi halaman */
    $objects[$contentId] =
        "<< /Length " . strlen($content) . " >>\n" .
        "stream\n" .
        $content .
        "endstream";
}

/* Daftar halaman */
$kids = implode(' ', $daftarHalaman);

$objects[2] =
    "<< /Type /Pages /Kids [$kids] /Count " .
    count($kelompokData) .
    " >>";

/* Susun file PDF */
ksort($objects);

$pdf = "%PDF-1.4\n";
$offsets = [0];

foreach ($objects as $id => $object) {
    $offsets[$id] = strlen($pdf);

    $pdf .= "$id 0 obj\n";
    $pdf .= $object . "\n";
    $pdf .= "endobj\n";
}

$xrefPosition = strlen($pdf);
$jumlahObjek = max(array_keys($objects)) + 1;

$pdf .= "xref\n";
$pdf .= "0 $jumlahObjek\n";
$pdf .= "0000000000 65535 f \n";

for ($i = 1; $i < $jumlahObjek; $i++) {
    if (isset($offsets[$i])) {
        $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
    } else {
        $pdf .= "0000000000 00000 f \n";
    }
}

$pdf .= "trailer\n";
$pdf .= "<< /Size $jumlahObjek /Root 1 0 R >>\n";
$pdf .= "startxref\n";
$pdf .= "$xrefPosition\n";
$pdf .= "%%EOF";

$namaFile = 'Laporan_PPDB_' . $jurusan . '.pdf';

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $namaFile . '"');
header('Content-Length: ' . strlen($pdf));

echo $pdf;
exit;
