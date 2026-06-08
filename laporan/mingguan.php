<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../helper.php';
require_once __DIR__ . '/_query.php';

$tanggal_awal = input('tanggal_awal');
$tanggal_akhir = input('tanggal_akhir');

if (!$tanggal_awal || !$tanggal_akhir) {
    $tanggal = input('tanggal', today_date());
    $date = new DateTime($tanggal);
    $date->modify('monday this week');
    $tanggal_awal = $date->format('Y-m-d');
    $date->modify('sunday this week');
    $tanggal_akhir = $date->format('Y-m-d');
}

if (!valid_date($tanggal_awal) || !valid_date($tanggal_akhir)) {
    json_response(false, "Format tanggal harus YYYY-MM-DD");
}

json_response(true, "success", laporan_absensi($koneksi, $tanggal_awal, $tanggal_akhir));

?>
