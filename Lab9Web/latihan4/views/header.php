<?php defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/css/style.css">
    <title><?= e($pageTitle ?? 'Aplikasi Data Barang') ?></title>
</head>
<body>
<div class="container <?= e($containerClass ?? '') ?>">
    <nav class="nav">
        <a href="index.php?page=dashboard" class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
        <a href="index.php?page=barang/list" class="<?= strpos($currentPage, 'barang/') === 0 ? 'active' : '' ?>">Data Barang</a>
    </nav>

    <?php if ($flash = getFlash()): ?>
        <div class="alert <?= e($flash['tipe']) ?>"><?= e($flash['pesan']) ?></div>
    <?php endif; ?>

    <main>
