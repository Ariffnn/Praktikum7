<?php
require_once 'koneksi.php';
require_once 'includes/helper.php';

$errors    = [];
$nama_menu = '';
$kategori  = '';
$harga     = '';
$stok      = '0';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_menu = trim($_POST['nama_menu'] ?? '');
    $kategori  = trim($_POST['kategori'] ?? '');
    $harga     = trim($_POST['harga'] ?? '');
    $stok      = trim($_POST['stok'] ?? '0');

    if ($nama_menu === '') {
        $errors['nama_menu'] = 'Nama menu wajib diisi.';
    } elseif (mb_strlen($nama_menu) > 150) {
        $errors['nama_menu'] = 'Nama menu maksimal 150 karakter.';
    }

    if ($kategori === '') {
        $errors['kategori'] = 'Kategori wajib diisi.';
    }

    if ($harga === '' || !ctype_digit($harga) || (int) $harga <= 0) {
        $errors['harga'] = 'Harga harus berupa angka lebih dari 0.';
    }

    if ($stok === '' || !ctype_digit($stok)) {
        $errors['stok'] = 'Stok harus bilangan bulat 0 atau lebih.';
    }

    if (count($errors) === 0) {
        $sql = "INSERT INTO menu (nama_menu, kategori, harga, stok) 
                VALUES (:nama_menu, :kategori, :harga, :stok)";
        $st = $pdo->prepare($sql);
        $st->execute([
            'nama_menu' => $nama_menu,
            'kategori'  => $kategori,
            'harga'     => (int) $harga,
            'stok'      => (int) $stok,
        ]);

        header('Location: index.php?sukses=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Menu - Rumah Makan Arif</title>
    <style>
        body { font-family: sans-serif; max-width: 500px; margin: 30px auto; line-height: 1.5; }
        .field { margin-bottom: 12px; }
        label { display: block; font-weight: bold; }
        input { width: 100%; padding: 7px; box-sizing: border-box; }
        .err { color: #d32f2f; font-size: 0.875rem; }
    </style>
</head>
<body>
    <h1>Tambah Menu Baru</h1>
    <p><a href="index.php">← Kembali ke daftar menu</a></p>

    <form method="POST" action="tambah.php">
        <div class="field">
            <label for="nama_menu">Nama Menu</label>
            <input type="text" id="nama_menu" name="nama_menu" value="<?= e($nama_menu) ?>">
            <?php if (isset($errors['nama_menu'])): ?><div class="err"><?= e($errors['nama_menu']) ?></div><?php endif; ?>
        </div>

        <div class="field">
            <label for="kategori">Kategori (misal: Makanan Berat, Minuman)</label>
            <input type="text" id="kategori" name="kategori" value="<?= e($kategori) ?>">
            <?php if (isset($errors['kategori'])): ?><div class="err"><?= e($errors['kategori']) ?></div><?php endif; ?>
        </div>

        <div class="field">
            <label for="harga">Harga (Rp)</label>
            <input type="number" id="harga" name="harga" value="<?= e($harga) ?>">
            <?php if (isset($errors['harga'])): ?><div class="err"><?= e($errors['harga']) ?></div><?php endif; ?>
        </div>

        <div class="field">
            <label for="stok">Stok Porsi</label>
            <input type="number" id="stok" name="stok" value="<?= e($stok) ?>">
            <?php if (isset($errors['stok'])): ?><div class="err"><?= e($errors['stok']) ?></div><?php endif; ?>
        </div>

        <button type="submit">Simpan Menu</button>
    </form>
</body>
</html>