# Sistem Informasi Manajemen Masjid (SIMAS)

Aplikasi web untuk membantu pengelolaan informasi dan administrasi masjid. Proyek ini dibuat menggunakan PHP Native dan MySQL/MariaDB.

## Teknologi

- PHP 8.0 atau lebih baru (disarankan PHP 8.1+)
- MySQL atau MariaDB
- Apache melalui XAMPP
- PDO untuk koneksi database
- HTML, CSS, dan JavaScript

## Fitur backend

- Login, logout, session, dan pembatasan role.
- Role: `admin`, `bendahara`, dan `pengurus`.
- Dashboard berdasarkan role.
- Pengelolaan profil masjid dan logo.
- Pengelolaan jadwal salat.
- Pengelolaan data petugas (imam, khatib, muadzin, atau keduanya).
- Pengelolaan jadwal petugas.
- Pengelolaan kegiatan masjid.
- Pengelolaan kategori infaq dan transaksi keuangan.
- Verifikasi transaksi oleh Admin.
- Laporan keuangan dan ekspor CSV.

## Persyaratan

1. XAMPP dengan Apache, PHP, dan MySQL aktif.
2. Ekstensi PHP `PDO`, `pdo_mysql`, dan `fileinfo` aktif.
3. Browser modern.

## Instalasi lokal

1. Salin folder proyek ke `C:\xampp\htdocs\sistem-informasi-manajemen-masjid`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka phpMyAdmin: `http://localhost/phpmyadmin`.
4. Buat database bernama `db_simas` melalui phpMyAdmin, lalu pilih database tersebut.
5. Pilih menu **Import**, lalu impor file `database/db_simas.sql` ke database yang sedang dipilih.
6. Periksa `config/database.php`. Konfigurasi bawaan XAMPP adalah host `localhost`, database `db_simas`, username `root`, dan password kosong.
7. Untuk hosting, isi nilai `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS` sesuai informasi database dari penyedia hosting. Jika hosting tidak menyediakan environment variable, ubah nilai default pada `config/database.php`.
8. Pastikan folder `assets/uploads` dapat ditulisi oleh PHP/web server untuk menyimpan logo.

> **Penting untuk hosting:** aplikasi ini menggunakan PHP dan MySQL/MariaDB, sehingga tidak dapat dijalankan sebagai situs statis atau hanya dengan membuka file PHP. Gunakan hosting yang mendukung PHP 8.0+ dan MySQL/MariaDB, aktifkan ekstensi `pdo_mysql` dan `fileinfo`, lalu unggah isi folder proyek ke `public_html` (atau subfolder yang diinginkan). Tidak perlu mengunggah folder `.git`.

## Membuat akun Admin pertama

Akun Admin tidak dibuat otomatis oleh file SQL. Buat satu kali melalui terminal agar password disimpan menggunakan `password_hash()`.

1. Buka PowerShell atau Command Prompt.
2. Jalankan:

   ```powershell
   cd C:\xampp\htdocs\sistem-informasi-manajemen-masjid
   C:\xampp\php\php.exe scripts\create_admin.php
   ```

3. Isi nama, username, email (opsional), dan password minimal 10 karakter saat diminta.
4. Setelah berhasil, buka `http://localhost/sistem-informasi-manajemen-masjid/admin/auth/login.php`.
5. Script hanya dapat dijalankan melalui PHP CLI dan akan berhenti jika akun Admin sudah ada.

Jika perintah PHP tidak ditemukan, gunakan path PHP XAMPP seperti contoh di atas. Jangan menaruh password asli di file SQL atau mengunggahnya ke GitHub.

## Hak akses

| Fitur | Admin | Bendahara | Pengurus |
|---|:---:|:---:|:---:|
| Dashboard | ✓ | ✓ | ✓ |
| Profil masjid | ✓ | – | – |
| Jadwal salat | ✓ | – | – |
| Kegiatan | ✓ | – | ✓ |
| Petugas dan jadwal petugas | ✓ | – | ✓ |
| Transaksi dan kategori keuangan | ✓ | ✓ | – |
| Verifikasi transaksi | ✓ | – | – |
| Laporan dan ekspor keuangan | ✓ | ✓ | – |

## Struktur penting

- `admin/` — halaman pengelolaan sesuai role.
- `config/` — konfigurasi database dan autentikasi.
- `database/db_simas.sql` — skema dan data kategori awal.
- `assets/` — CSS, JavaScript, dan file upload.
- `includes/` — navbar dan footer publik.
- `pages/` — halaman publik yang disiapkan untuk pengerjaan/integrasi frontend.
- `scripts/create_admin.php` — utilitas CLI untuk membuat Admin pertama.

## Keamanan dan catatan

- Query database menggunakan PDO prepared statements pada operasi yang menerima input.
- Formulir perubahan data menggunakan token CSRF.
- Password akun disimpan dalam bentuk hash.
- Hak akses diperiksa di sisi server, bukan hanya dengan menyembunyikan menu.
- Folder `config`, `database`, dan `scripts` dibatasi melalui `.htaccess` pada Apache.
- Eksekusi file PHP di `assets/uploads` diblokir melalui `.htaccess`.
- Untuk server produksi, gunakan akun database khusus (bukan `root`), HTTPS, password kuat, backup rutin, dan konfigurasi server yang sesuai.

## Pengujian sebelum demo

- [ ] Login dan logout untuk ketiga role.
- [ ] Pastikan role yang tidak berhak mendapat HTTP 403 saat membuka URL langsung.
- [ ] Uji tambah, edit, dan hapus data petugas serta jadwal petugas.
- [ ] Uji tambah, edit, dan hapus jadwal salat serta kegiatan.
- [ ] Uji transaksi belum diverifikasi, verifikasi Admin, dan larangan mengubah/menghapus transaksi terverifikasi.
- [ ] Cocokkan total laporan dengan transaksi berstatus `diverifikasi`.
- [ ] Unduh CSV dan buka menggunakan LibreOffice Calc atau Microsoft Excel.
- [ ] Uji unggah logo JPG/PNG/WEBP dan tolak file selain format tersebut.
- [ ] Uji website bersama frontend setelah branch digabung.

## Menjalankan aplikasi

Buka `http://localhost/sistem-informasi-manajemen-masjid/` untuk halaman publik dan `http://localhost/sistem-informasi-manajemen-masjid/admin/auth/login.php` untuk login pengelola. Pada hosting, gunakan domain atau subfolder tempat folder proyek diunggah, misalnya `https://domain-anda.com/`.

## Halaman Publik

Pengunjung dapat membuka halaman utama tanpa login. Menu publik menyediakan:

- Profil masjid dari tabel `profil_masjid`.
- Jadwal salat dari tabel `jadwal_sholat`.
- Jadwal imam, khatib, dan muadzin dari tabel `jadwal_petugas` serta `petugas_masjid`.
- Kegiatan yang berstatus `publikasi` dari tabel `kegiatan`.
- Ringkasan keuangan yang hanya menghitung transaksi berstatus `diverifikasi`.
- Informasi infaq dan sedekah beserta kontak masjid.

Menu **Login Pengelola** digunakan oleh akun admin, bendahara, dan pengurus. Data transaksi pribadi dan bukti transaksi tidak ditampilkan pada halaman publik.

## Catatan cakupan

Pada skema database saat ini belum tersedia tabel dan modul pengelolaan berita, jamaah, inventaris, atau program donasi terpisah. Halaman berita dan pengelolaan program donasi khusus belum dapat dianggap selesai sampai kebutuhan dan tabelnya ditambahkan.


## Jadwal Salat Otomatis

- SIMAS mengambil jadwal salat harian untuk Kabupaten Ponorogo, Jawa Timur melalui API Muslim myQuran v3.
- Zona waktu yang digunakan adalah `Asia/Jakarta` (WIB).
- Sinkronisasi otomatis dilakukan maksimal sekali sehari ketika halaman Home atau Jadwal Salat diakses. Tidak memerlukan input jadwal setiap hari atau cron job.
- Admin dapat menjalankan sinkronisasi kapan saja melalui **Dashboard → Jadwal Sholat → Perbarui Jadwal Otomatis Sekarang**.
- Jika API tidak tersedia, jadwal terakhir yang tersimpan di database tetap digunakan. Pastikan server XAMPP memiliki koneksi internet dan ekstensi PHP cURL aktif (atau `allow_url_fopen` aktif).
- Tabel `pengaturan_sistem` dibuat otomatis oleh modul; tabel tersebut juga sudah dicantumkan pada `database/db_simas.sql` untuk instalasi baru.
- Penambahan atau pengeditan manual tetap tersedia sebagai cadangan.

Sumber API dan dokumentasi: https://api.myquran.com/v3/doc
