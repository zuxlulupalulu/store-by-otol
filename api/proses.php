<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /kontak.html');
    exit;
}
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$pesan = trim($_POST['pesan'] ?? '');
$errors = [];
if ($nama === '' || strlen($nama) > 80) $errors[] = 'Nama wajib diisi (maksimal 80 karakter).';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) $errors[] = 'Email tidak valid.';
if ($pesan === '' || strlen($pesan) > 2000) $errors[] = 'Pesan wajib diisi (maksimal 2000 karakter).';
function esc($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Kontak</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="/index.html">Kelompok<span>Kami</span></a>
        <a class="button" href="/index.html">Kembali ke Home</a>
    </header>
    <main class="page">
        <section class="card" style="max-width:650px;margin:35px auto;text-align:center">
            <?php if ($errors): ?>
                <h1>Formulir belum benar</h1>
                <?php foreach ($errors as $e): ?>
                    <p><?= esc($e) ?></p>
                <?php endforeach; ?>
                <a class="button" href="/kontak.html">Kembali</a>
            <?php else: ?>
                <h1>Pesan berhasil diproses!</h1>
                <p>Terima kasih, <?= esc($nama) ?>. Data formulir berhasil divalidasi oleh PHP.</p>
                <p class="hint">Contoh ini belum mengirim email atau menyimpan pesan ke database.</p>
                <a class="button" href="/index.html">Kembali ke Home</a>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
