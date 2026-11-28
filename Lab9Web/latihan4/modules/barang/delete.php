<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

// Penghapusan hanya lewat POST + token CSRF, bukan lewat link (GET)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrfValid()) {
    setFlash('error', 'Permintaan hapus tidak valid.');
    redirect('barang/list');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false || $id === null) {
    setFlash('error', 'ID barang tidak valid.');
    redirect('barang/list');
}

$stmt = mysqli_prepare($conn, 'SELECT gambar FROM data_barang WHERE id_barang = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$barang = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$barang) {
    setFlash('error', 'Data barang tidak ditemukan.');
    redirect('barang/list');
}

$stmt = mysqli_prepare($conn, 'DELETE FROM data_barang WHERE id_barang = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

hapusFileGambar($barang['gambar']);

setFlash('success', 'Barang berhasil dihapus.');
redirect('barang/list');
