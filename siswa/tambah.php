<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../helper.php';

require_fields(['nama', 'nis', 'kelas']);

$nama = input('nama');
$nis = input('nis');
$kelas = input('kelas');

$stmt = mysqli_prepare($koneksi, "
    INSERT INTO siswa (nama, nis, kelas)
    VALUES (?, ?, ?)
");
mysqli_stmt_bind_param($stmt, "sss", $nama, $nis, $kelas);
$query = mysqli_stmt_execute($stmt);

if (!$query) {
    json_response(false, "Gagal tambah siswa", null, ["pesan" => "Gagal tambah siswa"]);
}

json_response(true, "Siswa berhasil ditambah", [
    "id" => mysqli_insert_id($koneksi)
], ["pesan" => "Siswa berhasil ditambah"]);

?>
