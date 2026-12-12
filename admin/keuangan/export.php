
<?php
require_once '../../config/database.php';
require_once '../../config/auth.php';

requireRole(['admin', 'bendahara']);

$bulan = filter_input(INPUT_GET, 'bulan', FILTER_VALIDATE_INT);
$tahun = filter_input(INPUT_GET, 'tahun', FILTER_VALIDATE_INT);

if (!$bulan || $bulan < 1 || $bulan > 12) {
    $bulan = (int) date('m');
}

if (!$tahun || $tahun < 2000 || $tahun > 2100) {
    $tahun = (int) date('Y');
}

$tanggalAwal = sprintf('%04d-%02d-01', $tahun, $bulan);
$tanggalAkhir = date('Y-m-t', strtotime($tanggalAwal));

$stmt = $pdo->prepare("
    SELECT
        t.id,
        t.tanggal,
        k.nama_kategori,
        t.jenis,
        t.jumlah,
        t.keterangan,
        u.nama AS nama_user
    FROM transaksi_keuangan t
    LEFT JOIN kategori_infaq k ON t.kategori_id = k.id
    LEFT JOIN users u ON t.user_id = u.id
    WHERE t.status = 'diverifikasi'
      AND t.tanggal BETWEEN ? AND ?
    ORDER BY t.tanggal ASC, t.id ASC
");

$stmt->execute([$tanggalAwal, $tanggalAkhir]);
$transaksi = $stmt->fetchAll();

$namaBulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];

function csvText($value) {
    $value = (string) ($value ?? '');

    if (preg_match('/^[\s]*[=+\-@]/u', $value)) {
        return "'" . $value;
    }

    return $value;
}

$filename = 'Laporan_Keuangan_SIMAS_' .
    $tahun . '_' . sprintf('%02d', $bulan) . '.csv';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');

fwrite($output, "\xEF\xBB\xBF");

fputcsv($output, ['LAPORAN KEUANGAN MASJID'], ';');
fputcsv($output, [
    'Periode',
    $namaBulan[$bulan] . ' ' . $tahun
], ';');

fputcsv($output, [], ';');

fputcsv($output, [
    'No',
    'Tanggal',
    'Kategori',
    'Jenis Transaksi',
    'Jumlah (Rp)',
    'Keterangan',
    'Dicatat Oleh'
], ';');

$totalPemasukan = 0;
$totalPengeluaran = 0;

foreach ($transaksi as $index => $item) {

    $jumlah = (float) $item['jumlah'];

    if ($item['jenis'] === 'pemasukan') {
        $totalPemasukan += $jumlah;
    } elseif ($item['jenis'] === 'pengeluaran') {
        $totalPengeluaran += $jumlah;
    }

    fputcsv($output, [
        $index + 1,
        $item['tanggal'],
        csvText($item['nama_kategori']),
        ucfirst($item['jenis']),
        $jumlah,
        csvText($item['keterangan']),
        csvText($item['nama_user'])
    ], ';');
}

// Ringkasan
fputcsv($output, [], ';');
fputcsv($output, ['RINGKASAN KEUANGAN'], ';');
fputcsv($output, ['Total Pemasukan', $totalPemasukan], ';');
fputcsv($output, ['Total Pengeluaran', $totalPengeluaran], ';');
fputcsv($output, [
    'Saldo',
    $totalPemasukan - $totalPengeluaran
], ';');

fclose($output);
exit;
