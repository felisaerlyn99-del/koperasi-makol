<?php
// frontend/js/data.php
// Menggantikan data produk contoh di data.js dengan data dari database MySQL.
// Bagian lain (alat sewa, dashboard petani) tetap memakai data contoh dari data.js.

require __DIR__ . '/../../koneksi.php';

header('Content-Type: application/javascript; charset=utf-8');
header('Cache-Control: no-store');

function slug_kategori($nama) {
    $s = strtolower($nama);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim($s, '-');
}

$produk   = null;
$kategori = [];

try {
    $rows = $pdo->query(
        "SELECT p.*, k.nama_kategori, u.nama_lengkap AS nama_penjual,
                (SELECT COALESCE(SUM(d.jumlah), 0)
                   FROM detail_pesanan d
                   JOIN pesanan o ON o.id_pesanan = d.id_pesanan
                  WHERE d.id_produk = p.id_produk
                    AND o.status_pesanan <> 'dibatalkan') AS terjual
         FROM produk p
         JOIN kategori k      ON k.id_kategori = p.id_kategori
         LEFT JOIN anggota a  ON a.id_anggota  = p.id_anggota
         LEFT JOIN users u    ON u.id_user     = a.id_user
         WHERE p.status = 'tersedia'
         ORDER BY p.id_produk"
    )->fetchAll();

    $produk = [];
    foreach ($rows as $r) {
        $slug = slug_kategori($r['nama_kategori']);
        $kategori[$slug] = $r['nama_kategori'];

        $produk[] = [
            'id'            => sprintf('PRD-%03d', $r['id_produk']),
            'dbId'          => (int)$r['id_produk'],
            'name'          => $r['nama_produk'],
            'category'      => $slug,
            'categoryName'  => $r['nama_kategori'],
            'price'         => (int)round($r['harga']),
            'originalPrice' => (int)round($r['harga']),   // belum ada fitur diskon
            'discount'      => '',
            'unit'          => '1 ' . $r['satuan'],
            'farmer'        => $r['nama_penjual'] ?: 'Koperasi',
            'rating'        => '-',                        // belum ada fitur ulasan
            'sold'          => (string)$r['terjual'],      // jumlah terjual sebenarnya
            'stock'         => (int)$r['stok'],
            'image'         => $r['gambar'] ? '../produk/' . rawurlencode($r['gambar']) : 'assets/bento-market.jpg',
            'description'   => (string)$r['deskripsi'],
            'freshness'     => '',
            'isOrganic'     => false,
        ];
    }
} catch (Throwable $e) {
    $produk = null; // jika query gagal, tetap pakai data contoh
}

// 1) Muat data contoh asli (mendefinisikan KOPERASI_DATA dan formatRupiah)
readfile(__DIR__ . '/data.js');

// 2) Timpa daftar produk dengan data dari database
if ($produk !== null) {
    $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP;

    $daftarKategori = [];
    foreach ($kategori as $slug => $nama) {
        $daftarKategori[] = ['slug' => $slug, 'name' => $nama];
    }

    echo "\nKOPERASI_DATA.products = " . json_encode($produk, $flags) . ";\n";
    echo "KOPERASI_DATA.categories = " . json_encode($daftarKategori, $flags) . ";\n";
}
