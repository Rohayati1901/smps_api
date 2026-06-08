<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../helper.php';

require_fields(['id', 'nama', 'nis', 'kelas']);

$id = (int) input('id');
$nama = input('nama');
$nis = input('nis');
$kelas = input('kelas');

$stmt = mysqli_prepare($koneksi, "
    UPDATE siswi
    SET nama = ?, nis = ?, kelas = ?
    WHERE id = ?
");
mysqli_stmt_bind_param($stmt, "sssi", $nama, $nis, $kelas, $id);
$query = mysqli_stmt_execute($stmt);

if (!$query) {
    json_response(false, "Gagal update siswi");
}

json_response(true, "Siswi berhasil diupdate");

?>
