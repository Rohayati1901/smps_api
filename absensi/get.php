<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../helper.php';

$tanggal = input('tanggal');
$sholat = input('sholat');
$kelas = input('kelas');
$jenis_kelamin = input('jenis_kelamin');
$gender = input('gender');

if ($gender !== null && $jenis_kelamin === null) {
    $jenis_kelamin = normalize_gender($gender);
} else {
    $jenis_kelamin = normalize_gender($jenis_kelamin);
}

$sql = "
    SELECT
        absensi.*,
        COALESCE(siswa.nama, siswi.nama) AS nama,
        COALESCE(siswa.kelas, siswi.kelas) AS kelas,
        COALESCE(siswa.nis, siswi.nis) AS nis
    FROM absensi
    LEFT JOIN siswa ON absensi.siswa_id = siswa.id AND absensi.jenis_kelamin = 'L'
    LEFT JOIN siswi ON absensi.siswa_id = siswi.id AND absensi.jenis_kelamin = 'P'
    WHERE 1 = 1
";
$params = [];
$types = "";

if ($tanggal) {
    $sql .= " AND absensi.tanggal = ?";
    $params[] = $tanggal;
    $types .= "s";
}

if ($sholat) {
    $sql .= " AND absensi.sholat = ?";
    $params[] = $sholat;
    $types .= "s";
}

if ($jenis_kelamin) {
    $sql .= " AND absensi.jenis_kelamin = ?";
    $params[] = $jenis_kelamin;
    $types .= "s";
}

if ($kelas) {
    $sql .= " AND COALESCE(siswa.kelas, siswi.kelas) = ?";
    $params[] = $kelas;
    $types .= "s";
}

$sql .= " ORDER BY absensi.id DESC";
$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    json_response(false, "Gagal menyiapkan query absensi");
}

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

json_response(true, "success", fetch_all_assoc($result));

?>
