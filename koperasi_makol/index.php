<?php
require 'koneksi.php';

// Pencarian (opsional)
$cari = trim($_GET['cari'] ?? '');

if ($cari !== '') {
    $stmt = $pdo->prepare(
        "SELECT * FROM produk
         WHERE status = 'tersedia' AND nama_produk LIKE ?
         ORDER BY nama_produk ASC"
    );
    $stmt->execute(['%' . $cari . '%']);
} else {
    $stmt = $pdo->query(
        "SELECT * FROM produk WHERE status = 'tersedia' ORDER BY nama_produk ASC"
    );
}
$produk = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Koperasi Pertanian - Katalog Produk</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <h1>Koperasi Pertanian</h1>
  <p>Pupuk dan pestisida untuk kebutuhan tani Anda</p>
</header>

<div class="container">

  <form class="filter" method="get">
    <input type="text" name="cari" placeholder="Cari produk..." value="<?= e($cari) ?>">
    <button type="submit">Cari</button>
  </form>

  <?php if (count($produk) === 0): ?>
    <div class="kosong">Produk tidak ditemukan.</div>
  <?php else: ?>
    <div class="grid">
      <?php foreach ($produk as $p): ?>
        <a class="card" href="detail.php?slug=<?= urlencode($p['slug']) ?>">
          <img src="produk/<?= e($p['gambar']) ?>" alt="<?= e($p['nama_produk']) ?>">
          <div class="info">
            <h3><?= e($p['nama_produk']) ?></h3>
            <div class="harga"><?= rupiah($p['harga']) ?></div>
            <div class="satuan">per <?= e($p['satuan']) ?></div>
            <div class="stok">Stok: <?= (int)$p['stok'] ?></div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>
</body>
</html>
