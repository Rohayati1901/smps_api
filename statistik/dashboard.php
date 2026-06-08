<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../helper.php';

$tanggal = input('tanggal', today_date());
$kelas = input('kelas');
$sholat = input('sholat');
$gender = input('gender');
$jenis_kelamin = input('jenis_kelamin');

if (!valid_date($tanggal)) {
    json_response(false, "Format tanggal harus YYYY-MM-DD");
}

if ($gender !== null && $jenis_kelamin === null) {
    $jenis_kelamin = normalize_gender($gender);
} else {
    $jenis_kelamin = normalize_gender($jenis_kelamin);
}

function count_query($koneksi, $sql, $types = "", $params = [])
{
    $stmt = mysqli_prepare($koneksi, $sql);

    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    return (int) ($row['total'] ?? 0);
}

$total_siswa_sql = "SELECT COUNT(*) AS total FROM siswa WHERE 1 = 1";
$total_siswi_sql = "SELECT COUNT(*) AS total FROM siswi WHERE 1 = 1";
$total_siswa_params = [];
$total_siswi_params = [];
$total_siswa_types = "";
$total_siswi_types = "";

if ($kelas) {
    $total_siswa_sql .= " AND kelas = ?";
    $total_siswa_params[] = $kelas;
    $total_siswa_types .= "s";
    $total_siswi_sql .= " AND kelas = ?";
    $total_siswi_params[] = $kelas;
    $total_siswi_types .= "s";
}

$total_siswa = $jenis_kelamin === 'P' ? 0 : count_query($koneksi, $total_siswa_sql, $total_siswa_types, $total_siswa_params);
$total_siswi = $jenis_kelamin === 'L' ? 0 : count_query($koneksi, $total_siswi_sql, $total_siswi_types, $total_siswi_params);
$total_students = $total_siswa + $total_siswi;

$absensi_sql = "
    SELECT LOWER(absensi.status) AS status, COUNT(*) AS total
    FROM absensi
    LEFT JOIN siswa ON absensi.siswa_id = siswa.id AND absensi.jenis_kelamin = 'L'
    LEFT JOIN siswi ON absensi.siswa_id = siswi.id AND absensi.jenis_kelamin = 'P'
    WHERE absensi.tanggal = ?
";
$absensi_params = [$tanggal];
$absensi_types = "s";

if ($kelas) {
    $absensi_sql .= " AND COALESCE(siswa.kelas, siswi.kelas) = ?";
    $absensi_params[] = $kelas;
    $absensi_types .= "s";
}

if ($sholat) {
    $absensi_sql .= " AND absensi.sholat = ?";
    $absensi_params[] = $sholat;
    $absensi_types .= "s";
}

if ($jenis_kelamin) {
    $absensi_sql .= " AND absensi.jenis_kelamin = ?";
    $absensi_params[] = $jenis_kelamin;
    $absensi_types .= "s";
}

$absensi_sql .= " GROUP BY LOWER(absensi.status)";
$stmt = mysqli_prepare($koneksi, $absensi_sql);
mysqli_stmt_bind_param($stmt, $absensi_types, ...$absensi_params);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$hadir_hari_ini = 0;
$uzur_hari_ini = 0;
$tidak_hadir_hari_ini = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $status = (string) $row['status'];
    $total = (int) $row['total'];

    if ($status === 'hadir') {
        $hadir_hari_ini += $total;
    } elseif ($status === 'uzur') {
        $uzur_hari_ini += $total;
    } else {
        $tidak_hadir_hari_ini += $total;
    }
}

json_response(true, "success", [
    "tanggal" => $tanggal,
    "filter" => [
        "kelas" => $kelas,
        "sholat" => $sholat,
        "gender" => $gender,
        "jenis_kelamin" => $jenis_kelamin
    ],
    "total_siswa" => $total_siswa,
    "total_siswi" => $total_siswi,
    "total_students" => $total_students,
    "present" => $hadir_hari_ini,
    "absent" => $tidak_hadir_hari_ini,
    "excused" => $uzur_hari_ini,
    "hadir_hari_ini" => $hadir_hari_ini,
    "tidak_hadir_hari_ini" => $tidak_hadir_hari_ini,
    "uzur_hari_ini" => $uzur_hari_ini
]);

?>
