<?php

function laporan_absensi($koneksi, $tanggal_awal, $tanggal_akhir)
{
    $sholat = input('sholat');
    $kelas = input('kelas');
    $gender = input('gender');
    $jenis_kelamin = input('jenis_kelamin');

    if ($gender !== null && $jenis_kelamin === null) {
        $jenis_kelamin = normalize_gender($gender);
    } else {
        $jenis_kelamin = normalize_gender($jenis_kelamin);
    }

    $sql = "
        SELECT
            absensi.id,
            absensi.siswa_id,
            absensi.jenis_kelamin,
            absensi.tanggal,
            absensi.sholat,
            absensi.status,
            COALESCE(siswa.nama, siswi.nama) AS nama,
            COALESCE(siswa.nis, siswi.nis) AS nis,
            COALESCE(siswa.kelas, siswi.kelas) AS kelas
        FROM absensi
        LEFT JOIN siswa ON absensi.siswa_id = siswa.id AND absensi.jenis_kelamin = 'L'
        LEFT JOIN siswi ON absensi.siswa_id = siswi.id AND absensi.jenis_kelamin = 'P'
        WHERE absensi.tanggal BETWEEN ? AND ?
    ";
    $params = [$tanggal_awal, $tanggal_akhir];
    $types = "ss";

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

    $sql .= " ORDER BY absensi.tanggal DESC, absensi.sholat ASC, kelas ASC, nama ASC";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = fetch_all_assoc($result);

    $ringkasan = [
        "hadir" => 0,
        "tidak_hadir" => 0,
        "uzur" => 0,
        "total" => count($data)
    ];

    foreach ($data as $row) {
        $status = strtolower((string) $row['status']);

        if ($status === 'hadir') {
            $ringkasan['hadir']++;
        } elseif ($status === 'uzur') {
            $ringkasan['uzur']++;
        } else {
            $ringkasan['tidak_hadir']++;
        }
    }

    return [
        "tanggal_awal" => $tanggal_awal,
        "tanggal_akhir" => $tanggal_akhir,
        "filter" => [
            "sholat" => $sholat,
            "kelas" => $kelas,
            "gender" => $gender,
            "jenis_kelamin" => $jenis_kelamin
        ],
        "ringkasan" => $ringkasan,
        "items" => $data
    ];
}

?>
