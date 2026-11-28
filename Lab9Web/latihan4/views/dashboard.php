<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

$pageTitle = 'Dashboard';
$hasil   = mysqli_query($conn, 'SELECT COUNT(*) AS total, COALESCE(SUM(stok), 0) AS total_stok FROM data_barang');
$ringkas = mysqli_fetch_assoc($hasil);
?>
<section>
    <h1>Dashboard</h1>
    <div class="stats">
        <div class="stat"><strong><?= (int) $ringkas['total'] ?></strong>Jenis barang</div>
        <div class="stat"><strong><?= (int) $ringkas['total_stok'] ?></strong>Total stok</div>
    </div>
    <a href="index.php?page=barang/list" class="btn-tambah">Lihat Data Barang</a>
</section>
