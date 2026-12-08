<?php
// koneksi.php - koneksi database & fungsi bantu

$host   = 'localhost';
$dbname = 'koperasi_tani';
$user   = 'root';   // default XAMPP
$pass   = '';       // default XAMPP (kosong)

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('Koneksi database gagal. Pastikan MySQL di XAMPP sudah dijalankan.');
}

// Format angka menjadi Rupiah: 75000 -> Rp 75.000
function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

// Cegah XSS saat menampilkan teks
function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}
