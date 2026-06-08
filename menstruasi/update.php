<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../helper.php';

require_fields(['id', 'siswi_id', 'tanggal_mulai', 'tanggal_selesai']);

$id = (int) input('id');
$siswi_id = (int) input('siswi_id');
$tanggal_mulai = input('tanggal_mulai');
$tanggal_selesai = input('tanggal_selesai');

if (!valid_date($tanggal_mulai) || !valid_date($tanggal_selesai)) {
    json_response(false, "Format tanggal harus YYYY-MM-DD");
}

if ($tanggal_selesai < $tanggal_mulai) {
    json_response(false, "Tanggal selesai tidak boleh sebelum tanggal mulai");
}

if (!siswi_exists($koneksi, $siswi_id)) {
    json_response(false, "Data siswi tidak ditemukan");
}

$stmt = mysqli_prepare($koneksi, "
    UPDATE menstruasi
    SET siswi_id = ?, tanggal_mulai = ?, tanggal_selesai = ?
    WHERE id = ?
");
mysqli_stmt_bind_param($stmt, "issi", $siswi_id, $tanggal_mulai, $tanggal_selesai, $id);
$query = mysqli_stmt_execute($stmt);

if (!$query) {
    json_response(false, "Gagal update menstruasi");
}

sync_uzur_absensi($koneksi, $siswi_id, $tanggal_mulai, $tanggal_selesai);

json_response(true, "Menstruasi berhasil diupdate");

?>
