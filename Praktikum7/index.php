<?php
require_once 'koneksi.php';
require_once 'includes/helper.php';

$cari = trim($_GET['cari'] ?? '');

if ($cari !== '') {
    $st = $pdo->prepare("SELECT id, nama_menu, kategori, harga, stok 
                         FROM menu 
                         WHERE nama_menu LIKE :kata OR kategori LIKE :kata 
                         ORDER BY nama_menu ASC");
    $st->execute(['kata' => "%$cari%"]);
} else {
    $st = $pdo->query("SELECT id, nama_menu, kategori, harga, stok 
                       FROM menu 
                       ORDER BY nama_menu ASC");
}

$daftarMenu = $st->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Menu - Rumah Makan Arif</title>
    <style>
        body { font-family: sans-serif; max-width: 850px; margin: 30px auto; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background: #f4f4f4; }
        .alert { padding: 10px; background: #e6ffed; border: 1px solid #34d058; margin-bottom: 15px; }
        .toolbar { display: flex; justify-content: space-between; gap: 10px; }
    </style>
</head>
<body>
    <h1>Daftar Menu Rumah Makan Arif</h1>

    <?php if (isset($_GET['sukses'])): ?>
        <div class="alert">Menu baru berhasil ditambahkan ke database!</div>
    <?php endif; ?>

    <div class="toolbar">
        <a href="tambah.php">+ Tambah Menu Baru</a>

        <form method="GET" action="index.php">
            <input type="text" name="cari" placeholder="Cari nama menu / kategori..." value="<?= e($cari) ?>">
            <button type="submit">Cari</button>
            <?php if ($cari !== ''): ?>
                <a href="index.php">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok Porsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($daftarMenu) === 0): ?>
                <tr>
                    <td colspan="6" style="text-align:center;">Data menu tidak ditemukan.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($daftarMenu as $i => $item): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= e($item['nama_menu']) ?></td>
                        <td><?= e($item['kategori']) ?></td>
                        <td>Rp <?= number_format((int) $item['harga'], 0, ',', '.') ?></td>
                        <td><?= e((string) $item['stok']) ?></td>
                        <td><a href="detail.php?id=<?= (int) $item['id'] ?>">Detail</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>