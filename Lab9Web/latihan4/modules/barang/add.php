<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

$pageTitle  = 'Tambah Barang';
$formAction = 'index.php?page=barang/add';
$errors     = [];
$form       = ['nama' => '', 'kategori' => 'Komputer', 'harga_jual' => '', 'harga_beli' => '', 'stok' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Isi ulang form dengan input terakhir (jika ada error)
    foreach ($form as $k => $v) {
        $form[$k] = is_string($_POST[$k] ?? null) ? $_POST[$k] : $v;
    }

    if (!csrfValid()) {
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        [$data, $errors] = validasiBarang($_POST);
        $gambar = '';

        if (!$errors) {
            $file    = $_FILES['file_gambar'] ?? ['error' => UPLOAD_ERR_NO_FILE];
            $adaFile = $file['error'] !== UPLOAD_ERR_NO_FILE;
            if ($adaFile) {
                $gambar = uploadGambar($file);
                if ($gambar === null) {
                    $errors[] = 'File gambar tidak valid (JPG/PNG/GIF/WEBP, maksimal 2 MB).';
                }
            }
        }

        if (!$errors) {
            $stmt = mysqli_prepare(
                $conn,
                'INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar) VALUES (?, ?, ?, ?, ?, ?)'
            );
            mysqli_stmt_bind_param(
                $stmt, 'ssiiis',
                $data['nama'], $data['kategori'], $data['harga_jual'], $data['harga_beli'], $data['stok'], $gambar
            );
            mysqli_stmt_execute($stmt);

            setFlash('success', 'Barang berhasil ditambahkan.');
            redirect('barang/list');
        }
    }
}
?>
<section>
    <h1>Tambah Barang</h1>
    <?= renderErrors($errors) ?>
    <div class="main">
        <?php require __DIR__ . '/../../views/form_barang.php'; ?>
    </div>
</section>
