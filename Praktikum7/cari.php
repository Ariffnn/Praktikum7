<?php
require_once 'koneksi.php';
require_once 'includes/helper.php';

$judul = $_GET["judul"] ?? "";
$hasil = [];

if ($judul !== "") {
    $statement = $pdo->prepare("SELECT * FROM buku WHERE judul = :judul");
    $statement->execute(["judul" => $judul]);
    $hasil = $statement->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cari Buku</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 30px auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>
    <h1>Cari Buku</h1>
    <p><a href="index.php">← Kembali ke daftar</a></p>

    <form method="GET" action="cari.php">
        <input type="text" name="judul" placeholder="Masukkan judul buku..." value="<?= e($judul) ?>">
        <button type="submit">Cari</button>
    </form>

    <?php if ($judul !== ""): ?>
        <?php if (count($hasil) === 0): ?>
            <p>Buku tidak ditemukan.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($hasil as $buku): ?>
                        <tr>
                            <td><?= e((string) $buku["id"]) ?></td>
                            <td><?= e($buku["judul"]) ?></td>
                            <td><?= e($buku["penulis"]) ?></td>
                            <td><?= e((string) $buku["tahun"]) ?></td>
                            <td><?= e((string) $buku["stok"]) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>