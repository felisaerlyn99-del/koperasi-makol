<?php
require 'koneksi.php';

$slug = $_GET['slug'] ?? '';

$stmt = $pdo->prepare(
    "SELECT p.*, k.nama_kategori
     FROM produk p
     JOIN kategori k ON p.id_kategori = k.id_kategori
     WHERE p.slug = ? AND p.status = 'tersedia'"
);
$stmt->execute([$slug]);
$p = $stmt->fetch();

if (!$p) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $p ? e($p['nama_produk']) . ' - ' : '' ?>Koperasi Pertanian</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <h1>Koperasi Pertanian</h1>
  <p>Pupuk dan pestisida untuk kebutuhan tani Anda</p>
</header>

<div class="container">
  <a class="kembali" href="index.php">&larr; Kembali ke katalog</a>

  <?php if (!$p): ?>
    <div class="kosong">Produk tidak ditemukan.</div>
  <?php else: ?>
    <div class="detail">
      <img src="produk/<?= e($p['gambar']) ?>" alt="<?= e($p['nama_produk']) ?>">

      <div>
        <h2><?= e($p['nama_produk']) ?></h2>
        <div class="harga"><?= rupiah($p['harga']) ?> <small>/ <?= e($p['satuan']) ?></small></div>

        <p><?= nl2br(e($p['deskripsi'])) ?></p>

        <table>
          <tr><td>Kategori</td><td><?= e($p['nama_kategori']) ?></td></tr>
          <tr><td>Stok</td><td><?= (int)$p['stok'] ?> <?= e($p['satuan']) ?></td></tr>
          <tr><td>Berat</td><td><?= number_format($p['berat_gram'], 0, ',', '.') ?> gram</td></tr>
        </table>
      </div>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
