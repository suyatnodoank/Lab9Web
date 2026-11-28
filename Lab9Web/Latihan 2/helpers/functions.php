<?php
// Format angka menjadi Rupiah
function formatRupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Menghitung NILAI potongan diskon
function hitungDiskon(float $harga, float $persen = 10): float
{
    return $harga * ($persen / 100);
}

// Validasi format email
function validasiEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Memotong teks panjang dan menambah "..."
function ringkasTeks(string $teks, int $batas = 100): string
{
    if (mb_strlen($teks) <= $batas) {
        return $teks;
    }
    return rtrim(mb_substr($teks, 0, $batas)) . '...';
}

// Escape output supaya aman dari XSS
function e(string $nilai): string
{
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
}