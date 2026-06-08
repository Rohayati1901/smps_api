<?php

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    json_response(false, "Gunakan metode POST");
}

$payload = json_decode(file_get_contents('php://input'), true);

if (!is_array($payload)) {
    $payload = $_POST;
}

$email = strtolower(trim((string) ($payload['email'] ?? '')));
$token = trim((string) ($payload['token'] ?? ''));

if ($email === '' || $token === '') {
    http_response_code(400);
    json_response(false, "Email dan token wajib diisi");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    json_response(false, "Email tidak valid");
}

$buat_tabel = mysqli_query($koneksi, "
    CREATE TABLE IF NOT EXISTS fcm_tokens (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        email VARCHAR(190) NOT NULL,
        token TEXT NOT NULL,
        token_hash CHAR(64) NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY uniq_fcm_token_hash (token_hash),
        UNIQUE KEY uniq_fcm_tokens_email (email),
        KEY idx_fcm_tokens_email (email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");

if (!$buat_tabel) {
    http_response_code(500);
    json_response(false, "Gagal menyiapkan tabel token");
}

mysqli_query($koneksi, "ALTER TABLE fcm_tokens ADD UNIQUE KEY uniq_fcm_tokens_email (email)");

$token_hash = hash('sha256', $token);
$cek = mysqli_prepare($koneksi, "SELECT id FROM fcm_tokens WHERE email = ? OR token_hash = ? LIMIT 1");
mysqli_stmt_bind_param($cek, "ss", $email, $token_hash);
mysqli_stmt_execute($cek);
$cek_result = mysqli_stmt_get_result($cek);
$existing = mysqli_fetch_assoc($cek_result);

if ($existing) {
    $id = (int) $existing['id'];
    $stmt = mysqli_prepare($koneksi, "
        UPDATE fcm_tokens
        SET email = ?, token = ?, token_hash = ?, updated_at = CURRENT_TIMESTAMP
        WHERE id = ?
    ");
} else {
    $stmt = mysqli_prepare($koneksi, "
        INSERT INTO fcm_tokens (email, token, token_hash)
        VALUES (?, ?, ?)
    ");
}

if (!$stmt) {
    http_response_code(500);
    json_response(false, "Gagal menyiapkan penyimpanan token");
}

if ($existing) {
    mysqli_stmt_bind_param($stmt, "sssi", $email, $token, $token_hash, $id);
} else {
    mysqli_stmt_bind_param($stmt, "sss", $email, $token, $token_hash);
}

if (!mysqli_stmt_execute($stmt)) {
    http_response_code(500);
    json_response(false, "Gagal menyimpan token");
}

json_response(true, "Token notifikasi berhasil disimpan", [
    "email" => $email
]);

?>
