<?php
require 'koneksi.php';

// Jika sudah login, langsung ke beranda
if (!empty($_SESSION['id_user'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'aktif'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true); // cegah session fixation

        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama']    = $user['nama_lengkap'];
        $_SESSION['role']    = $user['role'];

        header('Location: index.php');
        exit;
    } else {
        $error = 'Email atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk - Koperasi Pertanian</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
  <div class="form-box">
    <h2>Masuk</h2>

    <?php if (($_GET['daftar'] ?? '') === 'berhasil'): ?>
      <div class="alert ok">Pendaftaran berhasil. Silakan masuk.</div>
    <?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <form method="post">
      <label>Email</label>
      <input type="email" name="email" value="<?= e($email) ?>" required>

      <label>Password</label>
      <input type="password" name="password" required>

      <button type="submit">Masuk</button>
    </form>

    <p class="alt">Belum punya akun? <a href="register.php">Daftar</a></p>
  </div>
</div>
</body>
</html>
