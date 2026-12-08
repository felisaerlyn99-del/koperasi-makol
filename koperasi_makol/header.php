<header class="topbar">
  <div>
    <h1><a href="index.php">Koperasi Pertanian</a></h1>
    <p>Pupuk dan pestisida untuk kebutuhan tani Anda</p>
  </div>
  <nav>
    <?php if (!empty($_SESSION['id_user'])): ?>
      <span>Halo, <?= e($_SESSION['nama']) ?></span>
      <a href="logout.php">Keluar</a>
    <?php else: ?>
      <a href="login.php">Masuk</a>
      <a href="register.php">Daftar</a>
    <?php endif; ?>
  </nav>
</header>
