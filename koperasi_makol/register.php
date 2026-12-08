<?php
require 'koneksi.php';

$error = '';
$nama = $email = $no_hp = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = trim($_POST['nama'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $no_hp     = trim($_POST['no_hp'] ?? '');
    $password  = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($nama === '' || $email === '' || $password === '') {
        $error = 'Nama, email, dan password wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak sama.';
    } else {
        // Cek apakah email sudah terdaftar
        $cek = $pdo->prepare("SELECT id_user FROM users WHERE email = ?");
        $cek->execute([$email]);

        if ($cek->fetch()) {
            $error = 'Email sudah terdaftar. Silakan masuk.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare(
                "INSERT INTO users (nama_lengkap, email, password, no_hp, role)
                 VALUES (?, ?, ?, ?, 'pembeli')"
            );
            $ins->execute([$nama, $email, $hash, $no_hp]);

            header('Location: login.php?daftar=berhasil');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar - Koperasi Pertanian</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
  <div class="form-box">
    <h2>Daftar Akun</h2>

    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <form method="post">
      <label>Nama Lengkap</label>
      <input type="text" name="nama" value="<?= e($nama) ?>" required>

      <label>Email</label>
      <input type="email" name="email" value="<?= e($email) ?>" required>

      <label>No. HP</label>
      <input type="text" name="no_hp" value="<?= e($no_hp) ?>">

      <label>Password</label>
      <input type="password" name="password" required>

      <label>Konfirmasi Password</label>
      <input type="password" name="konfirmasi" required>

      <button type="submit">Daftar</button>
    </form>

    <p class="alt">Sudah punya akun? <a href="login.php">Masuk</a></p>
  </div>
</div>
</body>
</html>
