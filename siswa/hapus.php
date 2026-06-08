<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../helper.php';

require_fields(['id']);

$id = (int) input('id');

$stmt = mysqli_prepare($koneksi, "DELETE FROM siswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
$query = mysqli_stmt_execute($stmt);

if (!$query) {
    json_response(false, "Gagal hapus siswa");
}

json_response(true, "Siswa berhasil dihapus");

?>
