<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../helper.php';

$kelas = input('kelas');

if ($kelas) {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM siswa WHERE kelas = ? ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, "s", $kelas);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY id DESC");
}

json_response(true, "success", fetch_all_assoc($result));

?>
