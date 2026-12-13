<?php
/**
 * Sinkronisasi jadwal salat SIMAS dengan API Muslim myQuran v3.
 * Sinkronisasi berjalan maksimal sekali sehari saat website diakses.
 */

const SIMAS_PRAYER_API_BASE = 'https://api.myquran.com/v3';
const SIMAS_PRAYER_LOCATION_KEYWORD = 'ponorogo';
const SIMAS_PRAYER_TIMEZONE = 'Asia/Jakarta';

function prayerApiRequest(string $url): array
{
    $body = false;

    if (function_exists('curl_init')) {
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_TIMEOUT => 8,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_HTTPHEADER => ['Accept: application/json', 'User-Agent: SIMAS/1.0']
        ]);
        $body = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        if ($body === false || $status < 200 || $status >= 300) {
            throw new RuntimeException('API jadwal salat tidak dapat dihubungi (HTTP ' . $status . ').');
        }
    } else {
        $context = stream_context_create(['http' => [
            'method' => 'GET',
            'timeout' => 8,
            'header' => "Accept: application/json\r\nUser-Agent: SIMAS/1.0\r\n",
            'ignore_errors' => true
        ]]);
        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            throw new RuntimeException('Koneksi ke API jadwal salat gagal.');
        }
        $statusLine = $http_response_header[0] ?? '';
        if (!preg_match('/\s2\d\d\s/', $statusLine)) {
            throw new RuntimeException('API jadwal salat mengembalikan respons yang tidak berhasil.');
        }
    }

    $json = json_decode((string) $body, true);
    if (!is_array($json) || empty($json['status']) || !isset($json['data'])) {
        throw new RuntimeException('Format respons API jadwal salat tidak valid.');
    }
    return $json;
}

function prayerEnsureSettingsTable(PDO $pdo): void
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS pengaturan_sistem (
        kunci VARCHAR(100) NOT NULL PRIMARY KEY,
        nilai TEXT NULL,
        diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

function prayerGetSetting(PDO $pdo, string $key): ?string
{
    $stmt = $pdo->prepare('SELECT nilai FROM pengaturan_sistem WHERE kunci = ? LIMIT 1');
    $stmt->execute([$key]);
    $value = $stmt->fetchColumn();
    return $value === false ? null : (string) $value;
}

function prayerSetSetting(PDO $pdo, string $key, string $value): void
{
    $stmt = $pdo->prepare('INSERT INTO pengaturan_sistem (kunci, nilai) VALUES (?, ?) ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)');
    $stmt->execute([$key, $value]);
}

function prayerFindPonorogoId(): string
{
    $result = prayerApiRequest(SIMAS_PRAYER_API_BASE . '/sholat/kabkota/cari/' . rawurlencode(SIMAS_PRAYER_LOCATION_KEYWORD));
    $locations = $result['data'];
    if (isset($locations['id'])) {
        $locations = [$locations];
    }
    if (!is_array($locations)) {
        throw new RuntimeException('Daftar lokasi dari API tidak dikenali.');
    }

    foreach ($locations as $location) {
        if (!is_array($location)) continue;
        $name = strtoupper(trim((string) ($location['lokasi'] ?? $location['kabko'] ?? $location['nama'] ?? $location['name'] ?? '')));
        if (strpos($name, 'PONOROGO') !== false && !empty($location['id'])) {
            return (string) $location['id'];
        }
    }
    throw new RuntimeException('Kabupaten Ponorogo tidak ditemukan pada daftar lokasi API.');
}

/** Mengambil dan menyimpan jadwal untuk tanggal hari ini. */
function syncPrayerSchedule(PDO $pdo, bool $force = false): array
{
    $timezone = new DateTimeZone(SIMAS_PRAYER_TIMEZONE);
    $today = (new DateTimeImmutable('now', $timezone))->format('Y-m-d');

    prayerEnsureSettingsTable($pdo);
    $lastSync = prayerGetSetting($pdo, 'jadwal_sholat_sync_date');
    if (!$force && $lastSync === $today) {
        return ['success' => true, 'updated' => false, 'message' => 'Jadwal hari ini sudah diperbarui otomatis.'];
    }

    try {
        $locationId = prayerGetSetting($pdo, 'jadwal_sholat_location_id');
        if (!$locationId) {
            $locationId = prayerFindPonorogoId();
            prayerSetSetting($pdo, 'jadwal_sholat_location_id', $locationId);
        }

        $url = SIMAS_PRAYER_API_BASE . '/sholat/jadwal/' . rawurlencode($locationId) . '/' . $today . '?tz=' . rawurlencode(SIMAS_PRAYER_TIMEZONE);
        $result = prayerApiRequest($url);
        $data = $result['data'];
        $schedule = $data['jadwal'][$today] ?? $data['jadwal'] ?? null;
        if (is_array($schedule) && isset($schedule[$today]) && is_array($schedule[$today])) {
            $schedule = $schedule[$today];
        }

        $fields = ['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'];
        $values = [];
        foreach ($fields as $field) {
            $time = $schedule[$field] ?? null;
            if (!is_string($time) || !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $time)) {
                throw new RuntimeException('Data waktu ' . ucfirst($field) . ' dari API tidak lengkap.');
            }
            $values[] = strlen($time) === 5 ? $time . ':00' : $time;
        }

        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO jadwal_sholat (tanggal, subuh, dzuhur, ashar, maghrib, isya)
            VALUES (?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE subuh = VALUES(subuh), dzuhur = VALUES(dzuhur), ashar = VALUES(ashar), maghrib = VALUES(maghrib), isya = VALUES(isya)");
        $stmt->execute(array_merge([$today], $values));
        prayerSetSetting($pdo, 'jadwal_sholat_sync_date', $today);
        prayerSetSetting($pdo, 'jadwal_sholat_sync_at', (new DateTimeImmutable('now', $timezone))->format('Y-m-d H:i:s'));
        prayerSetSetting($pdo, 'jadwal_sholat_location_name', 'Kabupaten Ponorogo, Jawa Timur');
        $pdo->commit();

        return ['success' => true, 'updated' => true, 'message' => 'Jadwal salat Ponorogo berhasil diperbarui dari API.'];
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        error_log('SIMAS prayer sync: ' . $error->getMessage());
        return ['success' => false, 'updated' => false, 'message' => 'Sinkronisasi jadwal otomatis belum berhasil. Jadwal terakhir yang tersimpan tetap digunakan.'];
    }
}

// Pemanggilan ini aman untuk halaman publik: maksimal satu sinkronisasi per hari.
function ensurePrayerSchedule(PDO $pdo): void
{
    syncPrayerSchedule($pdo, false);
}
