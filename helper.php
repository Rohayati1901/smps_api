<?php

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
date_default_timezone_set('Asia/Jakarta');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

function json_response(bool $status, string $message = "success", mixed $data = null, array $extra = []): void
{
    $response = array_merge([
        "status" => (bool) $status,
        "message" => $message
    ], $extra);

    if ($status) {
        $response["data"] = $data ?? [];
    }

    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

function input(string $key, mixed $default = null): mixed
{
    if (isset($_POST[$key])) {
        return trim((string) $_POST[$key]);
    }

    if (isset($_GET[$key])) {
        return trim((string) $_GET[$key]);
    }

    return $default;
}

function require_fields(array $fields): void
{
    foreach ($fields as $field) {
        $value = input($field);

        if ($value === null || $value === '') {
            json_response(false, "Field {$field} wajib diisi");
        }
    }
}

function fetch_all_assoc(mysqli_result $result): array
{
    $data = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    return $data;
}

function valid_date(mixed $date): bool
{
    if ($date === null || $date === '') {
        return false;
    }

    $parsed = DateTime::createFromFormat('Y-m-d', $date);
    return $parsed && $parsed->format('Y-m-d') === $date;
}

function today_date(): string
{
    return date('Y-m-d');
}

function normalize_gender(mixed $value): ?string
{
    if ($value === null || $value === '') {
        return null;
    }

    $value = strtolower(trim((string) $value));

    if (in_array($value, ['l', 'male', 'laki-laki', 'laki_laki', 'putra'], true)) {
        return 'L';
    }

    if (in_array($value, ['p', 'female', 'perempuan', 'putri', 'siswi'], true)) {
        return 'P';
    }

    return strtoupper(substr($value, 0, 1));
}

function format_aladhan_time(mixed $value): string
{
    if ($value === null || $value === '') {
        return '';
    }

    if (preg_match('/\d{1,2}:\d{2}/', (string) $value, $matches)) {
        return $matches[0];
    }

    return (string) $value;
}

function fetch_aladhan_jadwal(string $tanggal, string $city = 'Jakarta', string $country = 'Indonesia', string $method = '20'): array
{
    if (!valid_date($tanggal)) {
        json_response(false, "Format tanggal harus YYYY-MM-DD");
    }

    $date = DateTime::createFromFormat('Y-m-d', $tanggal);
    $url = 'https://api.aladhan.com/v1/timingsByCity/' . $date->format('d-m-Y')
        . '?city=' . rawurlencode($city)
        . '&country=' . rawurlencode($country)
        . '&method=' . rawurlencode($method);

    $json = @file_get_contents($url);

    if ($json === false) {
        json_response(false, "Gagal mengambil jadwal sholat dari AlAdhan");
    }

    $payload = json_decode($json, true);

    if (!is_array($payload) || !isset($payload['data']['timings'])) {
        json_response(false, "Format jadwal sholat AlAdhan tidak valid");
    }

    $timings = $payload['data']['timings'];

    return [
        "tanggal" => $tanggal,
        "kota" => $city,
        "negara" => $country,
        "metode" => $method,
        "sumber" => "AlAdhan",
        "jadwal" => [
            "imsak" => format_aladhan_time($timings['Imsak'] ?? ''),
            "subuh" => format_aladhan_time($timings['Fajr'] ?? ''),
            "terbit" => format_aladhan_time($timings['Sunrise'] ?? ''),
            "dhuha" => format_aladhan_time($timings['Dhuha'] ?? ''),
            "dzuhur" => format_aladhan_time($timings['Dhuhr'] ?? ''),
            "ashar" => format_aladhan_time($timings['Asr'] ?? ''),
            "maghrib" => format_aladhan_time($timings['Maghrib'] ?? ''),
            "isya" => format_aladhan_time($timings['Isha'] ?? '')
        ],
        "meta" => $payload['data']['meta'] ?? []
    ];
}

function siswi_exists(mysqli $koneksi, int $siswi_id): bool
{
    $stmt = mysqli_prepare($koneksi, "SELECT id FROM siswi WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $siswi_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    return mysqli_num_rows($result) > 0;
}

function sync_uzur_absensi(mysqli $koneksi, int $siswi_id, string $tanggal_mulai, string $tanggal_selesai): void
{
    $sholat_list = ['Subuh', 'Dzuhur', 'Ashar', 'Maghrib', 'Isya'];
    $start = new DateTime($tanggal_mulai);
    $end = new DateTime($tanggal_selesai);
    $end->modify('+1 day');
    $period = new DatePeriod($start, new DateInterval('P1D'), $end);

    foreach ($period as $date) {
        $tanggal = $date->format('Y-m-d');

        foreach ($sholat_list as $sholat) {
            $cek = mysqli_prepare($koneksi, "
                SELECT id FROM absensi
                WHERE siswa_id = ? AND jenis_kelamin = 'P' AND tanggal = ? AND sholat = ?
                LIMIT 1
            ");
            mysqli_stmt_bind_param($cek, "iss", $siswi_id, $tanggal, $sholat);
            mysqli_stmt_execute($cek);
            $result = mysqli_stmt_get_result($cek);
            $row = mysqli_fetch_assoc($result);

            if ($row) {
                $status = 'Uzur';
                $id = (int) $row['id'];
                $update = mysqli_prepare($koneksi, "UPDATE absensi SET status = ? WHERE id = ?");
                mysqli_stmt_bind_param($update, "si", $status, $id);
                mysqli_stmt_execute($update);
            } else {
                $jenis_kelamin = 'P';
                $status = 'Uzur';
                $insert = mysqli_prepare($koneksi, "
                    INSERT INTO absensi (siswa_id, jenis_kelamin, tanggal, sholat, status)
                    VALUES (?, ?, ?, ?, ?)
                ");
                mysqli_stmt_bind_param($insert, "issss", $siswi_id, $jenis_kelamin, $tanggal, $sholat, $status);
                mysqli_stmt_execute($insert);
            }
        }
    }
}

?>
