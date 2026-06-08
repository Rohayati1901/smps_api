<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../helper.php';
require_once __DIR__ . '/_query.php';

$tanggal = input('tanggal', today_date());

if (!valid_date($tanggal)) {
    json_response(false, "Format tanggal harus YYYY-MM-DD");
}

json_response(true, "success", laporan_absensi($koneksi, $tanggal, $tanggal));

?>
