<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../helper.php';
require_once __DIR__ . '/_query.php';

$tahun = input('tahun', date('Y'));
$bulan = input('bulan', date('m'));

if (!preg_match('/^\d{4}$/', $tahun) || !preg_match('/^\d{1,2}$/', $bulan)) {
    json_response(false, "Tahun atau bulan tidak valid");
}

$bulan = str_pad((string) (int) $bulan, 2, '0', STR_PAD_LEFT);
$tanggal_awal = "{$tahun}-{$bulan}-01";
$tanggal_akhir = date('Y-m-t', strtotime($tanggal_awal));

json_response(true, "success", laporan_absensi($koneksi, $tanggal_awal, $tanggal_akhir));

?>
