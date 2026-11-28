<?php defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.'); ?>
<form method="post" action="<?= e($formAction) ?>" enctype="multipart/form-data">
    <?= csrfField() ?>
    <div class="input">
        <label for="nama">Nama Barang</label>
        <input type="text" id="nama" name="nama" value="<?= e($form['nama']) ?>" required>
    </div>
    <div class="input">
        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori">
            <?php foreach (daftarKategori() as $kat): ?>
                <option value="<?= e($kat) ?>" <?= $form['kategori'] === $kat ? 'selected' : '' ?>><?= e($kat) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="input">
        <label for="harga_jual">Harga Jual</label>
        <input type="text" id="harga_jual" name="harga_jual" value="<?= e($form['harga_jual']) ?>" required>
    </div>
    <div class="input">
        <label for="harga_beli">Harga Beli</label>
        <input type="text" id="harga_beli" name="harga_beli" value="<?= e($form['harga_beli']) ?>" required>
    </div>
    <div class="input">
        <label for="stok">Stok</label>
        <input type="text" id="stok" name="stok" value="<?= e($form['stok']) ?>" required>
    </div>
    <div class="input">
        <label for="file_gambar">File Gambar</label>
        <input type="file" id="file_gambar" name="file_gambar" accept="image/*">
        <?php if (!empty($form['gambar'])): ?>
            <small>Gambar saat ini: <?= e($form['gambar']) ?> (kosongkan jika tidak ingin mengganti)</small>
        <?php endif; ?>
    </div>
    <div class="submit">
        <input type="submit" value="Simpan">
    </div>
</form>
