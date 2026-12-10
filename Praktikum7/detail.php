<?php
require_once 'koneksi.php';
require_once 'includes/helper.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit('ID menu tidak valid.');
}

$st = $pdo->prepare("SELECT * FROM menu WHERE id = :id");
$st->execute(['id' => $id]);
$menu = $st->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Menu - Rumah Makan Arif</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 30px auto; line-height: 1.6; }
    </style>
</head>
<body>
    <h1>Detail Menu</h1>
    <p><a href="index.php">← Kembali ke daftar menu</a></p>

    <?php if ($menu === false): ?>
        <p>Menu tidak ditemukan.</p>
    <?php else: ?>
        <ul>
            <li><strong>ID:</strong> <?= e((string) $menu['id']) ?></li>
            <li><strong>Nama Menu:</strong> <?= e($menu['nama_menu']) ?></li>
            <li><strong>Kategori:</strong> <?= e($menu['kategori']) ?></li>
            <li><strong>Harga:</strong> Rp <?= number_format((int) $menu['harga'], 0, ',', '.') ?></li>
            <li><strong>Stok Porsi:</strong> <?= e((string) $menu['stok']) ?></li>
        </ul>
    <?php endif; ?>
</body>
</html>