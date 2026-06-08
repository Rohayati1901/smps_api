<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../helper.php';

require_fields(['email']);

$email = strtolower(input('email'));

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(false, "Email tidak valid");
}

$stmt = mysqli_prepare($koneksi, "
    SELECT role
    FROM users
    WHERE email = ? AND aktif = 1
    LIMIT 1
");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    json_response(false, "Role tidak ditemukan");
}

json_response(true, "success", [
    "email" => $email,
    "role" => $user['role']
], [
    "role" => $user['role']
]);

?>
