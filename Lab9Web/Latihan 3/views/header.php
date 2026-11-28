<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Latihan 3 - Router PHP</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Latihan 3: Router Aman</h1>
        <p>Satu pintu masuk, untuk membuka pintu lainnya</p>
    </header>
    <nav>
        <a href="index.php?page=home"    class="<?= $page === 'home' ? 'active' : '' ?>">Home</a>
        <a href="index.php?page=profil"  class="<?= $page === 'profil' ? 'active' : '' ?>">Profil</a>
        <a href="index.php?page=produk"  class="<?= $page === 'produk' ? 'active' : '' ?>">Produk</a>
        <a href="index.php?page=kontak"  class="<?= $page === 'kontak' ? 'active' : '' ?>">Kontak</a>
        <a href="index.php?page=tentang" class="<?= $page === 'tentang' ? 'active' : '' ?>">Tentang</a>
    </nav>
    <main>