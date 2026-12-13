<?php
require_once '../../config/database.php';
require_once '../../config/auth.php';

requireRole(['admin', 'bendahara']);

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function rupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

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
        COALESCE(SUM(CASE
            WHEN jenis = 'pemasukan' THEN jumlah
            ELSE 0
        END), 0) AS pemasukan,

        COALESCE(SUM(CASE
            WHEN jenis = 'pengeluaran' THEN jumlah
            ELSE 0
        END), 0) AS pengeluaran,

        COUNT(*) AS jumlah_transaksi

    FROM transaksi_keuangan
    WHERE status = 'diverifikasi'
      AND tanggal BETWEEN ? AND ?
");

$stmt->execute([$tanggalAwal, $tanggalAkhir]);
$ringkasan = $stmt->fetch();

$totalPemasukan = (float) $ringkasan['pemasukan'];
$totalPengeluaran = (float) $ringkasan['pengeluaran'];
$saldo = $totalPemasukan - $totalPengeluaran;

$stmt = $pdo->prepare("
    SELECT
        t.*,
        k.nama_kategori,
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
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Keuangan - SIMAS</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>

<body>

    <h1>Laporan Keuangan Masjid</h1>

    <p>
        Login sebagai:
        <strong><?= e($_SESSION['user']['nama']) ?></strong>
    </p>

    <a href="index.php">Kembali ke Manajemen Keuangan</a>

    <hr>

    <h2>Filter Laporan</h2>

    <form method="GET">

        <label>Bulan:</label>

        <select name="bulan">
            <?php foreach ($namaBulan as $nomor => $nama): ?>
                <option value="<?= $nomor ?>" <?= $bulan === $nomor ? 'selected' : '' ?>>
                    <?= e($nama) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Tahun:</label>

        <select name="tahun">
            <?php for ($y = (int) date('Y'); $y >= 2020; $y--): ?>
                <option value="<?= $y ?>" <?= $tahun === $y ? 'selected' : '' ?>>
                    <?= $y ?>
                </option>
            <?php endfor; ?>
        </select>

        <button type="submit">Tampilkan Laporan</button>

    </form>

    <hr>

    <h2>
        Laporan Periode
        <?= e($namaBulan[$bulan]) . ' ' . $tahun ?>
    </h2>

    <p>
        Total Pemasukan:
        <strong><?= rupiah($totalPemasukan) ?></strong>
    </p>

    <p>
        Total Pengeluaran:
        <strong><?= rupiah($totalPengeluaran) ?></strong>
    </p>

    <p>
        Saldo:
        <strong><?= rupiah($saldo) ?></strong>
    </p>

    <p>
        Jumlah Transaksi:
        <strong><?= (int) $ringkasan['jumlah_transaksi'] ?></strong>
    </p>

    <hr>

    <h2>Rincian Transaksi</h2>

    <table border="1" cellpadding="8" cellspacing="0">

        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
                <th>Dicatat Oleh</th>
            </tr>
        </thead>

        <tbody>

            <?php if (count($transaksi) > 0): ?>

                <?php foreach ($transaksi as $index => $item): ?>

                    <tr>
                        <td><?= $index + 1 ?></td>

                        <td><?= e($item['tanggal']) ?></td>

                        <td>
                            <?= e($item['nama_kategori'] ?? '-') ?>
                        </td>

                        <td>
                            <?= e(ucfirst($item['jenis'])) ?>
                        </td>

                        <td>
                            <?= rupiah($item['jumlah']) ?>
                        </td>

                        <td>
                            <?= e($item['keterangan'] ?? '-') ?>
                        </td>

                        <td>
                            <?= e($item['nama_user'] ?? '-') ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7">
                        Tidak ada transaksi terverifikasi pada periode ini.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

    <br>

    <a href="export.php?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>">
        <button type="button">Download Excel (CSV)</button>
    </a>

    <button onclick="window.print()">Cetak Laporan</button>

</body>

</html>