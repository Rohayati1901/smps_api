<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../helper.php';

require_fields(['id', 'status']);

$id = (int) input('id');
$status = input('status');

$stmt = mysqli_prepare($koneksi, "
    UPDATE absensi
    SET status = ?
    WHERE id = ?
");
mysqli_stmt_bind_param($stmt, "si", $status, $id);
$query = mysqli_stmt_execute($stmt);

if (!$query) {
    json_response(false, "Gagal update absensi");
}

json_response(true, "Absensi berhasil diupdate");

?>
