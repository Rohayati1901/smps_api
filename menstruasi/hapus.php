<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../helper.php';

require_fields(['id']);

$id = (int) input('id');

$stmt = mysqli_prepare($koneksi, "DELETE FROM menstruasi WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
$query = mysqli_stmt_execute($stmt);

if (!$query) {
    json_response(false, "Gagal hapus menstruasi");
}

json_response(true, "Menstruasi berhasil dihapus");

?>
