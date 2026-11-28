<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

$pageTitle = 'Ubah Barang';
$errors    = [];

// id selalu diambil dari URL dan divalidasi sebagai bilangan bulat
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    setFlash('error', 'ID barang tidak valid.');
    redirect('barang/list');
}

$stmt = mysqli_prepare($conn, 'SELECT * FROM data_barang WHERE id_barang = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$barang = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$barang) {
    setFlash('error', 'Data barang tidak ditemukan.');
    redirect('barang/list');
}

$form       = $barang;
$formAction = 'index.php?page=barang/edit&id=' . $id;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['nama', 'kategori', 'harga_jual', 'harga_beli', 'stok'] as $k) {
        if (is_string($_POST[$k] ?? null)) {
            $form[$k] = $_POST[$k];
        }
    }

    if (!csrfValid()) {
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        [$data, $errors] = validasiBarang($_POST);
        $gambarBaru = null;

        if (!$errors) {
            $file    = $_FILES['file_gambar'] ?? ['error' => UPLOAD_ERR_NO_FILE];
            $adaFile = $file['error'] !== UPLOAD_ERR_NO_FILE;
            if ($adaFile) {
                $gambarBaru = uploadGambar($file);
                if ($gambarBaru === null) {
                    $errors[] = 'File gambar tidak valid (JPG/PNG/GIF/WEBP, maksimal 2 MB).';
                }
            }
        }

        if (!$errors) {
            if ($gambarBaru !== null) {
                $stmt = mysqli_prepare(
                    $conn,
                    'UPDATE data_barang SET nama = ?, kategori = ?, harga_jual = ?, harga_beli = ?, stok = ?, gambar = ? WHERE id_barang = ?'
                );
                mysqli_stmt_bind_param(
                    $stmt, 'ssiiisi',
                    $data['nama'], $data['kategori'], $data['harga_jual'], $data['harga_beli'], $data['stok'], $gambarBaru, $id
                );
            } else {
                $stmt = mysqli_prepare(
                    $conn,
                    'UPDATE data_barang SET nama = ?, kategori = ?, harga_jual = ?, harga_beli = ?, stok = ? WHERE id_barang = ?'
                );
                mysqli_stmt_bind_param(
                    $stmt, 'ssiiii',
                    $data['nama'], $data['kategori'], $data['harga_jual'], $data['harga_beli'], $data['stok'], $id
                );
            }
            mysqli_stmt_execute($stmt);

            if ($gambarBaru !== null) {
                hapusFileGambar($barang['gambar']); // hapus gambar lama
            }

            setFlash('success', 'Barang berhasil diubah.');
            redirect('barang/list');
        }
    }
}
?>
<section>
    <h1>Ubah Barang</h1>
    <?= renderErrors($errors) ?>
    <div class="main">
        <?php require __DIR__ . '/../../views/form_barang.php'; ?>
    </div>
</section>
