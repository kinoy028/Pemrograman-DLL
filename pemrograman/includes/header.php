<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/functions.php';

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="page-shell">
    <aside class="sidebar">
        <div>
            <p class="eyebrow">Panel Admin</p>
            <h1><?= e(APP_NAME) ?></h1>
            <p class="sidebar-copy">Kelola data warga, hitung kelayakan, dan tentukan prioritas bantuan secara objektif.</p>
        </div>
        <nav class="nav-menu">
            <a href="<?= BASE_URL ?>/admin/dashboard.php">Dashboard</a>
            <a href="<?= BASE_URL ?>/admin/citizens.php">Data Warga</a>
            <a href="<?= BASE_URL ?>/admin/ranking.php">Ranking Kelayakan</a>
            <a href="<?= BASE_URL ?>/logout.php">Logout</a>
        </nav>
        <div class="sidebar-user">
            <span>Login sebagai</span>
            <strong><?= e($_SESSION['admin_name'] ?? 'Administrator') ?></strong>
            <small class="role-chip"><?= e(admin_role_label()) ?></small>
        </div>
    </aside>
    <main class="content">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>
