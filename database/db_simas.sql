CREATE DATABASE IF NOT EXISTS db_simas CHARACTER
SET
    utf8mb4 COLLATE utf8mb4_unicode_ci;

USE db_simas;

CREATE TABLE
    IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM ('admin', 'bendahara', 'pengurus') NOT NULL,
        status ENUM ('aktif', 'nonaktif') DEFAULT 'aktif',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE = InnoDB;

CREATE TABLE
    IF NOT EXISTS profil_masjid (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama_masjid VARCHAR(150) NOT NULL,
        alamat TEXT,
        deskripsi TEXT,
        telepon VARCHAR(20),
        email VARCHAR(100),
        logo VARCHAR(255),
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE = InnoDB;

CREATE TABLE
    IF NOT EXISTS pengaturan_sistem (
        kunci VARCHAR(100) NOT NULL PRIMARY KEY,
        nilai TEXT NULL,
        diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE = InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE
    IF NOT EXISTS jadwal_sholat (
        id INT AUTO_INCREMENT PRIMARY KEY,
        tanggal DATE NOT NULL UNIQUE,
        subuh TIME NOT NULL,
        dzuhur TIME NOT NULL,
        ashar TIME NOT NULL,
        maghrib TIME NOT NULL,
        isya TIME NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE = InnoDB;

CREATE TABLE
    IF NOT EXISTS petugas_masjid (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        jenis ENUM ('imam', 'khatib', 'muadzin', 'keduanya') NOT NULL,
        nomor_telepon VARCHAR(20),
        alamat TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE = InnoDB;

CREATE TABLE
    IF NOT EXISTS jadwal_petugas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        petugas_id INT NOT NULL,
        tanggal DATE NOT NULL,
        waktu TIME,
        jenis_agenda ENUM ('imam', 'khatib', 'muadzin') NOT NULL,
        keterangan TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_jadwal_petugas FOREIGN KEY (petugas_id) REFERENCES petugas_masjid (id) ON UPDATE CASCADE ON DELETE RESTRICT
    ) ENGINE = InnoDB;

CREATE TABLE
    IF NOT EXISTS kegiatan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        judul VARCHAR(150) NOT NULL,
        deskripsi TEXT,
        tanggal DATE NOT NULL,
        waktu TIME,
        lokasi VARCHAR(150),
        gambar VARCHAR(255),
        status ENUM ('draft', 'publikasi') DEFAULT 'draft',
        created_by INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_kegiatan_user FOREIGN KEY (created_by) REFERENCES users (id) ON UPDATE CASCADE ON DELETE SET NULL
    ) ENGINE = InnoDB;

CREATE TABLE
    IF NOT EXISTS kategori_infaq (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama_kategori VARCHAR(100) NOT NULL,
        jenis ENUM ('pemasukan', 'pengeluaran') NOT NULL,
        keterangan TEXT,
        UNIQUE KEY uq_kategori_nama_jenis (nama_kategori, jenis)
    ) ENGINE = InnoDB;

CREATE TABLE
    IF NOT EXISTS transaksi_keuangan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        kategori_id INT NOT NULL,
        user_id INT,
        jenis ENUM ('pemasukan', 'pengeluaran') NOT NULL,
        jumlah DECIMAL(15, 2) NOT NULL,
        tanggal DATE NOT NULL,
        keterangan TEXT,
        bukti_transaksi VARCHAR(255),
        status ENUM ('tercatat', 'diverifikasi') DEFAULT 'tercatat',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_transaksi_kategori FOREIGN KEY (kategori_id) REFERENCES kategori_infaq (id) ON UPDATE CASCADE ON DELETE RESTRICT,
        CONSTRAINT fk_transaksi_user FOREIGN KEY (user_id) REFERENCES users (id) ON UPDATE CASCADE ON DELETE SET NULL
    ) ENGINE = InnoDB;

INSERT INTO
    kategori_infaq (nama_kategori, jenis)
SELECT
    'Infaq Jumat',
    'pemasukan'
WHERE
    NOT EXISTS (
        SELECT
            1
        FROM
            kategori_infaq
        WHERE
            nama_kategori = 'Infaq Jumat'
            AND jenis = 'pemasukan'
    );

INSERT INTO
    kategori_infaq (nama_kategori, jenis)
SELECT
    'Sedekah',
    'pemasukan'
WHERE
    NOT EXISTS (
        SELECT
            1
        FROM
            kategori_infaq
        WHERE
            nama_kategori = 'Sedekah'
            AND jenis = 'pemasukan'
    );

INSERT INTO
    kategori_infaq (nama_kategori, jenis)
SELECT
    'Infaq Umum',
    'pemasukan'
WHERE
    NOT EXISTS (
        SELECT
            1
        FROM
            kategori_infaq
        WHERE
            nama_kategori = 'Infaq Umum'
            AND jenis = 'pemasukan'
    );

INSERT INTO
    kategori_infaq (nama_kategori, jenis)
SELECT
    'Donasi Pembangunan',
    'pemasukan'
WHERE
    NOT EXISTS (
        SELECT
            1
        FROM
            kategori_infaq
        WHERE
            nama_kategori = 'Donasi Pembangunan'
            AND jenis = 'pemasukan'
    );

INSERT INTO
    kategori_infaq (nama_kategori, jenis)
SELECT
    'Operasional Masjid',
    'pengeluaran'
WHERE
    NOT EXISTS (
        SELECT
            1
        FROM
            kategori_infaq
        WHERE
            nama_kategori = 'Operasional Masjid'
            AND jenis = 'pengeluaran'
    );

INSERT INTO
    kategori_infaq (nama_kategori, jenis)
SELECT
    'Listrik dan Air',
    'pengeluaran'
WHERE
    NOT EXISTS (
        SELECT
            1
        FROM
            kategori_infaq
        WHERE
            nama_kategori = 'Listrik dan Air'
            AND jenis = 'pengeluaran'
    );

INSERT INTO
    kategori_infaq (nama_kategori, jenis)
SELECT
    'Pemeliharaan Masjid',
    'pengeluaran'
WHERE
    NOT EXISTS (
        SELECT
            1
        FROM
            kategori_infaq
        WHERE
            nama_kategori = 'Pemeliharaan Masjid'
            AND jenis = 'pengeluaran'
    );