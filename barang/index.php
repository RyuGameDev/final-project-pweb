<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();

$keyword = trim($_GET['q'] ?? '');

if ($keyword !== '') {
    $stmt = $pdo->prepare('SELECT * FROM barang WHERE nama_barang LIKE ? OR kode_barang LIKE ? ORDER BY nama_barang');
    $stmt->execute(["%{$keyword}%", "%{$keyword}%"]);
} else {
    $stmt = $pdo->query('SELECT * FROM barang ORDER BY nama_barang');
}

$items = $stmt->fetchAll();

$pageTitle = 'Data Barang';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="page-head">
    <div>
        <h1>Data Barang</h1>
        <p class="muted">Kelola barang yang dapat dipinjam.</p>
    </div>
    <a class="btn primary" href="/barang/create.php">Tambah Barang</a>
</section>

<form class="toolbar" method="get">
    <input type="search" name="q" value="<?= e($keyword) ?>" placeholder="Cari kode atau nama barang">
    <button class="btn" type="submit">Cari</button>
</form>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Kondisi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td data-label="Kode"><?= e($item['kode_barang']) ?></td>
                    <td data-label="Nama Barang"><?= e($item['nama_barang']) ?></td>
                    <td data-label="Kategori"><?= e($item['kategori']) ?></td>
                    <td data-label="Stok"><?= (int) $item['stok'] ?></td>
                    <td data-label="Kondisi"><?= e($item['kondisi']) ?></td>
                    <td data-label="Aksi" class="table-actions">
                        <a class="btn small" href="/barang/edit.php?id=<?= (int) $item['id'] ?>">Edit</a>
                        <form method="post" action="/barang/delete.php" data-confirm="Hapus barang ini? Data yang terhubung juga dapat ikut berubah.">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                            <button class="btn small danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$items): ?>
                <tr><td colspan="6" class="empty">Belum ada data barang.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
