<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

$pageTitle      = 'Data Barang';
$containerClass = 'wide';

$result = mysqli_query($conn, 'SELECT * FROM data_barang ORDER BY id_barang DESC');
?>
<section>
    <h1>Data Barang</h1>
    <div class="main">
        <a href="index.php?page=barang/add" class="btn-tambah">Tambah Barang</a>
        <table>
            <tr>
                <th>Gambar</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga Jual</th>
                <th>Harga Beli</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td>
                        <?php if (!empty($row['gambar'])): ?>
                            <img src="<?= e(UPLOAD_URL . $row['gambar']) ?>" alt="<?= e($row['nama']) ?>" width="80">
                        <?php endif; ?>
                    </td>
                    <td><?= e($row['nama']) ?></td>
                    <td><?= e($row['kategori']) ?></td>
                    <td><?= formatRupiah($row['harga_jual']) ?></td>
                    <td><?= formatRupiah($row['harga_beli']) ?></td>
                    <td><?= e($row['stok']) ?></td>
                    <td class="aksi">
                        <a class="ubah" href="index.php?page=barang/edit&amp;id=<?= (int) $row['id_barang'] ?>">Ubah</a>
                        <form method="post" action="index.php?page=barang/delete"
                              onsubmit="return confirm('Yakin mau hapus data ini?')">
                            <?= csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int) $row['id_barang'] ?>">
                            <button type="submit" class="hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7">Belum ada data</td></tr>
            <?php endif; ?>
        </table>
    </div>
</section>
