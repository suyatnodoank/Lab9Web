<?php
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/header.php';

$produk = [
    ['nama' => 'Keyboard Mekanik', 'harga' => 350000, 'diskon' => 15,
     'deskripsi' => 'Keyboard mekanik dengan switch biru, backlight RGB, dan rangka aluminium yang kokoh untuk pemakaian harian maupun gaming.'],
    ['nama' => 'Mouse Wireless', 'harga' => 120000, 'diskon' => 10,
     'deskripsi' => 'Mouse nirkabel ringan dengan baterai awet dan sensor presisi tinggi.'],
    ['nama' => 'Headset Gaming', 'harga' => 275000, 'diskon' => 20,
     'deskripsi' => 'Headset dengan suara surround, mikrofon peredam bising, dan bantalan telinga empuk untuk dipakai berjam-jam.'],
];
?>

<section class="content">
    <h2>Daftar Produk</h2>

    <?php foreach ($produk as $p): ?>
        <?php
        $potongan  = hitungDiskon($p['harga'], $p['diskon']);
        $hargaAkhir = $p['harga'] - $potongan;
        ?>
        <div class="card">
            <h3><?= e($p['nama']) ?></h3>
            <p><?= e(ringkasTeks($p['deskripsi'], 70)) ?></p>
            <p>Harga: <s><?= formatRupiah($p['harga']) ?></s></p>
            <p>Diskon <?= $p['diskon'] ?>%: -<?= formatRupiah($potongan) ?></p>
            <p><strong>Bayar: <?= formatRupiah($hargaAkhir) ?></strong></p>
        </div>
    <?php endforeach; ?>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>