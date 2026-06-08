<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "smps";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    header("Content-Type: application/json; charset=utf-8");
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => "Koneksi database gagal"
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

mysqli_set_charset($koneksi, "utf8mb4");

?>
