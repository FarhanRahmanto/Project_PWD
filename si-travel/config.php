<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       
define('DB_PASS', '');           
define('DB_NAME', 'si_travel');

// Koneksi MySQLi
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('<h3 style="font-family:sans-serif;color:#c0392b;padding:2rem;">
         Koneksi database gagal: ' . $conn->connect_error . '<br>
         Pastikan MySQL berjalan dan kredensial di config.php sudah benar.</h3>');
}
$conn->set_charset('utf8mb4');


function formatHarga($angka) {
    return 'Rp' . number_format($angka, 2, ',', '.');
}

// Helper: generate kode referensi unik  WL-XXXX-XX
function generateKodeRef() {
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $part1 = '';
    $part2 = '';
    for ($i = 0; $i < 4; $i++) $part1 .= $chars[random_int(0, strlen($chars)-1)];
    for ($i = 0; $i < 2; $i++) $part2 .= $chars[random_int(0, strlen($chars)-1)];
    return 'WL-' . $part1 . '-' . $part2;
}
?>