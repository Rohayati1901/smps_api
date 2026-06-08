<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../helper.php';

$siswi_id = input('siswi_id');
$tanggal = input('tanggal');

$sql = "
    SELECT menstruasi.*, siswi.nama, siswi.nis, siswi.kelas
    FROM menstruasi
    INNER JOIN siswi ON menstruasi.siswi_id = siswi.id
    WHERE 1 = 1
";
$params = [];
$types = "";

if ($siswi_id) {
    $sql .= " AND menstruasi.siswi_id = ?";
    $params[] = (int) $siswi_id;
    $types .= "i";
}

if ($tanggal) {
    $sql .= " AND ? BETWEEN menstruasi.tanggal_mulai AND menstruasi.tanggal_selesai";
    $params[] = $tanggal;
    $types .= "s";
}

$sql .= " ORDER BY menstruasi.tanggal_mulai DESC, menstruasi.id DESC";
$stmt = mysqli_prepare($koneksi, $sql);

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

json_response(true, "success", fetch_all_assoc($result));

?>
