<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../helper.php';

require_fields(['siswa_id', 'jenis_kelamin', 'tanggal', 'sholat', 'status']);

$siswa_id = (int) input('siswa_id');
$jenis_kelamin = normalize_gender(input('jenis_kelamin'));
$tanggal = input('tanggal');
$sholat = input('sholat');
$status = input('status');

if (!in_array($jenis_kelamin, ['L', 'P'], true)) {
    json_response(false, "Jenis kelamin tidak valid");
}

if (!valid_date($tanggal)) {
    json_response(false, "Format tanggal harus YYYY-MM-DD");
}

$tabel = $jenis_kelamin === 'L' ? 'siswa' : 'siswi';
$cek_siswa = mysqli_prepare($koneksi, "SELECT id FROM {$tabel} WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($cek_siswa, "i", $siswa_id);
mysqli_stmt_execute($cek_siswa);
$siswa_result = mysqli_stmt_get_result($cek_siswa);

if (mysqli_num_rows($siswa_result) === 0) {
    json_response(false, "Data siswa tidak ditemukan");
}

$cek = mysqli_prepare($koneksi, "
    SELECT id FROM absensi
    WHERE siswa_id = ? AND jenis_kelamin = ? AND tanggal = ? AND sholat = ?
    LIMIT 1
");
mysqli_stmt_bind_param($cek, "isss", $siswa_id, $jenis_kelamin, $tanggal, $sholat);
mysqli_stmt_execute($cek);
$cek_result = mysqli_stmt_get_result($cek);

if (mysqli_num_rows($cek_result) > 0) {
    json_response(false, "Absensi sudah ada");
}

$stmt = mysqli_prepare($koneksi, "
    INSERT INTO absensi (siswa_id, jenis_kelamin, tanggal, sholat, status)
    VALUES (?, ?, ?, ?, ?)
");
mysqli_stmt_bind_param($stmt, "issss", $siswa_id, $jenis_kelamin, $tanggal, $sholat, $status);
$query = mysqli_stmt_execute($stmt);

if (!$query) {
    if (mysqli_errno($koneksi) === 1062) {
        json_response(false, "Absensi sudah ada");
    }

    json_response(false, "Gagal tambah absensi");
}

json_response(true, "Absensi berhasil ditambah", [
    "id" => mysqli_insert_id($koneksi)
]);

?>
