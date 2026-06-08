<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../helper.php';

require_fields(['email', 'role']);

$nama = input('nama', '');
$email = strtolower(input('email'));
$role = input('role');
$foto = input('foto', '');
$roles = ['admin', 'guru_laki_laki', 'guru_perempuan'];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(false, "Email tidak valid");
}

if (!in_array($role, $roles, true)) {
    json_response(false, "Role tidak valid");
}

$stmt = mysqli_prepare($koneksi, "
    INSERT INTO users (nama, email, role, foto, aktif)
    VALUES (?, ?, ?, ?, 1)
    ON DUPLICATE KEY UPDATE
        nama = VALUES(nama),
        role = VALUES(role),
        foto = VALUES(foto),
        aktif = 1
");
mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $role, $foto);
$query = mysqli_stmt_execute($stmt);

if (!$query) {
    json_response(false, "Gagal simpan user");
}

json_response(true, "User berhasil disimpan", [
    "email" => $email,
    "role" => $role
], [
    "role" => $role
]);

?>
