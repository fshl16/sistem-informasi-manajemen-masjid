
<?php
require_once '../../config/database.php';
require_once '../../config/auth.php';

requireRole(['admin', 'bendahara']);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function rupiah($angka) {
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$stmt = $pdo->query("
    SELECT
        COALESCE(SUM(CASE
            WHEN jenis = 'pemasukan' THEN jumlah
            ELSE 0
        END), 0) AS total_pemasukan,
        COALESCE(SUM(CASE
            WHEN jenis = 'pengeluaran' THEN jumlah
            ELSE 0
        END), 0) AS total_pengeluaran
    FROM transaksi_keuangan
    WHERE status = 'diverifikasi'
");

$ringkasan = $stmt->fetch();

$totalPemasukan = (float) $ringkasan['total_pemasukan'];
$totalPengeluaran = (float) $ringkasan['total_pengeluaran'];
$saldo = $totalPemasukan - $totalPengeluaran;

$stmt = $pdo->query("
    SELECT
        t.*,
        k.nama_kategori,
        u.nama AS nama_user
    FROM transaksi_keuangan t
    LEFT JOIN kategori_infaq k ON t.kategori_id = k.id
    LEFT JOIN users u ON t.user_id = u.id
    ORDER BY t.tanggal DESC, t.id DESC
");

$transaksi = $stmt->fetchAll();

$pesan = $_GET['pesan'] ?? '';

$daftarPesan = [
    'transaksi_berhasil' => 'Transaksi berhasil ditambahkan.',
    'transaksi_diperbarui' => 'Transaksi berhasil diperbarui.',
    'transaksi_dihapus' => 'Transaksi berhasil dihapus.',
    'transaksi_tidak_ditemukan' => 'Transaksi tidak ditemukan.',
    'transaksi_sudah_diverifikasi' => 'Transaksi sudah diverifikasi sebelumnya.',
    'transaksi_terverifikasi' => 'Transaksi berhasil diverifikasi.',
    'transaksi_gagal_verifikasi' => 'Transaksi gagal diverifikasi.'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Keuangan - SIMAS</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(getBaseUrl(), ENT_QUOTES, 'UTF-8'); ?>/assets/css/admin.css">
</head>

<body>

<h1>Manajemen Keuangan Masjid</h1>

<p>
    Login sebagai:
    <strong><?= e($_SESSION['user']['nama']) ?></strong>
    (<?= e($_SESSION['user']['role']) ?>)
</p>

<a href="../dashboard.php">Kembali ke Dashboard</a>

<hr>

<?php if (isset($daftarPesan[$pesan])): ?>
    <p style="color:green;">
        <?= e($daftarPesan[$pesan]) ?>
    </p>
<?php endif; ?>

<h2>Ringkasan Keuangan</h2>

<p>Total Pemasukan: <strong><?= rupiah($totalPemasukan) ?></strong></p>
<p>Total Pengeluaran: <strong><?= rupiah($totalPengeluaran) ?></strong></p>
<p>Saldo: <strong><?= rupiah($saldo) ?></strong></p>

<small>*Saldo hanya menghitung transaksi yang sudah diverifikasi.</small>

<hr>

<h2>Menu Keuangan</h2>

<a href="tambah.php">+ Tambah Transaksi</a> |
<a href="kategori.php">Kelola Kategori Infaq</a> |
<a href="laporan.php">Laporan Keuangan</a>

<hr>

<h2>Daftar Transaksi</h2>

<table border="1" cellpadding="8" cellspacing="0">

    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Kategori</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
            <th>Status</th>
            <th>Dicatat Oleh</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

    <?php if (count($transaksi) > 0): ?>

        <?php foreach ($transaksi as $index => $item): ?>

            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= e($item['tanggal']) ?></td>
                <td><?= e($item['nama_kategori'] ?? '-') ?></td>
                <td><?= e(ucfirst($item['jenis'])) ?></td>
                <td><?= rupiah($item['jumlah']) ?></td>
                <td><?= e($item['keterangan'] ?? '-') ?></td>
                <td><?= e(ucfirst($item['status'] ?? 'tercatat')) ?></td>
                <td><?= e($item['nama_user'] ?? '-') ?></td>

                <td>
                    <?php if ($item['status'] !== 'diverifikasi'): ?>

                        <a href="edit.php?id=<?= (int) $item['id'] ?>">Edit</a>

                        <form
                            action="hapus.php"
                            method="POST"
                            style="display:inline;"
                            onsubmit="return confirm('Yakin ingin menghapus transaksi ini?');"
                        >
                            <input type="hidden" name="csrf_token"
                                   value="<?= e($_SESSION['csrf_token']) ?>">

                            <input type="hidden" name="id"
                                   value="<?= (int) $item['id'] ?>">

                            <button type="submit">Hapus</button>
                        </form>

                        <?php if ($_SESSION['user']['role'] === 'admin'): ?>

                            <form
                                action="verifikasi.php"
                                method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('Verifikasi transaksi ini?');"
                            >
                                <input type="hidden" name="csrf_token"
                                       value="<?= e($_SESSION['csrf_token']) ?>">

                                <input type="hidden" name="id"
                                       value="<?= (int) $item['id'] ?>">

                                <button type="submit">Verifikasi</button>
                            </form>

                        <?php endif; ?>

                    <?php else: ?>

                        <span>Sudah diverifikasi</span>

                    <?php endif; ?>
                </td>
            </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="9">Belum ada transaksi keuangan.</td>
        </tr>

    <?php endif; ?>

    </tbody>

</table>

</body>
</html>
