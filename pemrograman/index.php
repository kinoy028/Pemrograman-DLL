<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect_to('/admin/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $statement = $pdo->prepare('SELECT * FROM admins WHERE username = :username LIMIT 1');
    $statement->execute(['username' => $username]);
    $admin = $statement->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        login_admin($admin);
        set_flash('success', 'Login berhasil. Selamat datang di panel admin.');
        redirect_to('/admin/dashboard.php');
    }

    set_flash('danger', 'Username atau password tidak valid.');
    redirect_to('/index.php');
}

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="login-body">
<section class="login-wrap">
    <div class="login-hero">
        <p class="eyebrow">Sistem Profesional</p>
        <h1>Seleksi Penerima Bantuan Pemerintah</h1>
        <p>Platform ini membantu admin menilai warga berdasarkan penghasilan, jumlah tanggungan, kondisi rumah, status pekerjaan, dan indikator sosial lain secara konsisten.</p>
        <div class="feature-list">
            <span>Login admin aman</span>
            <span>CRUD data warga</span>
            <span>Ranking prioritas otomatis</span>
        </div>
    </div>

    <form class="login-card" method="post">
        <div>
            <p class="eyebrow">Akses Admin</p>
            <h2>Masuk ke Dashboard</h2>
            <p>Gunakan akun administrator untuk mulai mengelola data penerima bantuan.</p>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <label>
            Username
            <input type="text" name="username" placeholder="Masukkan username" required>
        </label>

        <label>
            Password
            <input type="password" name="password" placeholder="Masukkan password" required>
        </label>

        <button type="submit" class="btn btn-primary">Login Admin</button>

        <div class="login-note">
            <strong>Super Admin:</strong> admin / admin123<br>
            <strong>Admin Biasa:</strong> petugas / petugas123
        </div>
    </form>
</section>
</body>
</html>
