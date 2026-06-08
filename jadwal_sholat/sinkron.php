<?php

require_once __DIR__ . '/../helper.php';

$tanggal = input('tanggal', today_date());
$city = input('city', input('kota', 'Jakarta'));
$country = input('country', input('negara', 'Indonesia'));
$method = input('method', '20');

json_response(true, "Jadwal sholat berhasil disinkronkan", fetch_aladhan_jadwal($tanggal, $city, $country, $method));

?>
