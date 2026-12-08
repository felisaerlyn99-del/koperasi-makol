<?php
// frontend/api/_db.php
// Pengaturan database + fungsi bantu untuk semua endpoint API.
// File ini tidak mencetak apa pun saat di-include.

// ====== PENGATURAN DATABASE (sesuaikan bila perlu) ======
const DB_HOST = 'localhost';
const DB_NAME = 'koperasi_tani';
const DB_USER = 'root';   // bawaan XAMPP
const DB_PASS = '';       // bawaan XAMPP (kosong)

// ====== REKENING KOPERASI (ditampilkan ke pembeli yang memilih Transfer Bank) ======
const REKENING = [
    'bank'      => 'Nama Bank (contoh: BRI)',
    'nomor'     => '0000-00-000000-00-0',
    'atas_nama' => 'Koperasi Tani Makmur',
];
// =========================================================

function db() {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }
    return $pdo;
}

function mulai_sesi() {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

function json_keluar($data, $kode = 200) {
    http_response_code($kode);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// Membaca body JSON dari permintaan POST.
// Hanya menerima Content-Type: application/json (juga melindungi dari CSRF
// karena form lintas-situs tidak bisa mengirim tipe ini).
function baca_json() {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        json_keluar(['ok' => false, 'pesan' => 'Metode tidak diizinkan.'], 405);
    }
    $tipe = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($tipe, 'application/json') === false) {
        json_keluar(['ok' => false, 'pesan' => 'Format permintaan tidak valid.'], 415);
    }
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        json_keluar(['ok' => false, 'pesan' => 'Data tidak valid.'], 400);
    }
    return $data;
}

// Ambil data user yang sedang login (atau null).
function user_sekarang() {
    mulai_sesi();
    if (empty($_SESSION['id_user'])) {
        return null;
    }
    $s = db()->prepare(
        "SELECT id_user, nama_lengkap, email, no_hp, alamat, role
         FROM users WHERE id_user = ? AND status = 'aktif'"
    );
    $s->execute([(int)$_SESSION['id_user']]);
    $u = $s->fetch();
    return $u ?: null;
}

function wajib_login() {
    $u = user_sekarang();
    if (!$u) {
        json_keluar(['ok' => false, 'pesan' => 'Silakan masuk terlebih dahulu.', 'perlu_login' => true], 401);
    }
    return $u;
}

// Peran di template: 'petani' atau 'pembeli'. Anggota koperasi = petani mitra.
function peran_template($role) {
    return $role === 'anggota' ? 'petani' : 'pembeli';
}

function data_user($u) {
    return [
        'id'    => (int)$u['id_user'],
        'nama'  => $u['nama_lengkap'],
        'email' => $u['email'],
        'no_hp' => (string)$u['no_hp'],
        'alamat'=> (string)$u['alamat'],
        'role'  => $u['role'],
        'peran' => peran_template($u['role']),
    ];
}

function rupiah_teks($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}
