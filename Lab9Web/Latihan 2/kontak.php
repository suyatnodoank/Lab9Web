<?php
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/header.php';

$pesanStatus = '';
$email = '';
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    if (!validasiEmail($email)) {
        $pesanStatus = 'error';
    } else {
        $pesanStatus = 'ok';
    }
}; 
?>

<section class="content">
    <h2>Hubungi Kami</h2>

    <?php if ($pesanStatus === 'error'): ?>
        <p class="alert error">Format email tidak valid.</p>
    <?php elseif ($pesanStatus === 'ok'): ?>
        <p class="alert ok">
            Terima kasih, <?= e($email) ?>! Ringkasan pesan lo:
            "<?= e(ringkasTeks($pesan, 50)) ?>"
        </p>
    <?php endif; ?>

    <form method="post" action="">
        <p>
            <label for="email">Email</label><br>
            <input type="text" id="email" name="email" value="<?= e($email) ?>" required>
        </p>
        <p>
            <label for="pesan">Pesan</label><br>
            <textarea id="pesan" name="pesan" rows="4" required><?= e($pesan) ?></textarea>
        </p>
        <button type="submit">Kirim</button>
    </form>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>