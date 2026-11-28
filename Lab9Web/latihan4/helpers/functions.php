<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

/* ---------- Tampilan ---------- */

// Escape output agar aman dari XSS
function e($nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

function formatRupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function renderErrors(array $errors): string
{
    if (!$errors) {
        return '';
    }
    $html = '<div class="alert error"><ul>';
    foreach ($errors as $err) {
        $html .= '<li>' . e($err) . '</li>';
    }
    return $html . '</ul></div>';
}

/* ---------- Navigasi dan pesan ---------- */

// Redirect ke rute di dalam aplikasi
function redirect(string $page): void
{
    header('Location: index.php?page=' . $page);
    exit;
}

function setFlash(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/* ---------- CSRF ---------- */

function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

function csrfValid(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && is_string($_POST['csrf'])
        && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

/* ---------- Validasi data barang ---------- */

function daftarKategori(): array
{
    return ['Komputer', 'Elektronik', 'Hand Phone'];
}

// Return: [data_bersih, daftar_error]
function validasiBarang(array $input): array
{
    $errors = [];
    $ambil  = fn(string $k): string => is_string($input[$k] ?? null) ? trim($input[$k]) : '';
    $opsi   = ['options' => ['min_range' => 0, 'max_range' => 999999999]];

    $nama      = $ambil('nama');
    $kategori  = $ambil('kategori');
    $hargaJual = filter_var($ambil('harga_jual'), FILTER_VALIDATE_INT, $opsi);
    $hargaBeli = filter_var($ambil('harga_beli'), FILTER_VALIDATE_INT, $opsi);
    $stok      = filter_var($ambil('stok'), FILTER_VALIDATE_INT, $opsi);

    if ($nama === '' || mb_strlen($nama) > 100) {
        $errors[] = 'Nama barang wajib diisi (maksimal 100 karakter).';
    }
    if (!in_array($kategori, daftarKategori(), true)) {
        $errors[] = 'Kategori tidak valid.';
    }
    if ($hargaJual === false) {
        $errors[] = 'Harga jual harus berupa angka bulat (0 atau lebih).';
    }
    if ($hargaBeli === false) {
        $errors[] = 'Harga beli harus berupa angka bulat (0 atau lebih).';
    }
    if ($stok === false) {
        $errors[] = 'Stok harus berupa angka bulat (0 atau lebih).';
    }

    $data = [
        'nama'       => $nama,
        'kategori'   => $kategori,
        'harga_jual' => $hargaJual,
        'harga_beli' => $hargaBeli,
        'stok'       => $stok,
    ];
    return [$data, $errors];
}

/* ---------- Upload gambar ---------- */

// Return nama file baru jika sukses, null jika gagal/tidak valid
function uploadGambar(array $file): ?string
{
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return null;
    }

    $info = @getimagesize($file['tmp_name']);
    if ($info === false) {
        return null;
    }
    $ekstensi = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_GIF  => 'gif',
        IMAGETYPE_WEBP => 'webp',
    ][$info[2]] ?? null;
    if ($ekstensi === null) {
        return null;
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    $namaBaru = bin2hex(random_bytes(8)) . '.' . $ekstensi;

    return move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $namaBaru) ? $namaBaru : null;
}

function hapusFileGambar(?string $nama): void
{
    if (empty($nama)) {
        return;
    }
    $path = UPLOAD_DIR . basename($nama);
    if (is_file($path)) {
        unlink($path);
    }
}
