<?php
require_once __DIR__ . '/../includes/init.php';
require_login();

if (is_admin()) {
    $stmt = $pdo->query(
        'SELECT p.*, u.nama AS nama_user, b.nama_barang, b.kode_barang
         FROM peminjaman p
         JOIN users u ON p.user_id = u.id
         JOIN barang b ON p.barang_id = b.id
         ORDER BY p.created_at DESC'
    );
} else {
    $stmt = $pdo->prepare(
        'SELECT p.*, u.nama AS nama_user, b.nama_barang, b.kode_barang
         FROM peminjaman p
         JOIN users u ON p.user_id = u.id
         JOIN barang b ON p.barang_id = b.id
         WHERE p.user_id = ?
         ORDER BY p.created_at DESC'
    );
    $stmt->execute([current_user()['id']]);
}

$loans = $stmt->fetchAll();

$pageTitle = 'Data Peminjaman';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="page-head">
    <div>
        <h1>Data Peminjaman</h1>
        <p class="muted"><?= is_admin() ? 'Kelola seluruh pengajuan peminjaman.' : 'Pantau pengajuan peminjaman Anda.' ?></p>
    </div>
    <a class="btn primary" href="/peminjaman/create.php">Ajukan Peminjaman</a>
</section>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Peminjam</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($loans as $loan): ?>
                <tr>
                    <td data-label="Peminjam"><?= e($loan['nama_user']) ?></td>
                    <td data-label="Barang"><?= e($loan['kode_barang'] . ' - ' . $loan['nama_barang']) ?></td>
                    <td data-label="Jumlah"><?= (int) $loan['jumlah'] ?></td>
                    <td data-label="Tanggal"><?= e($loan['tanggal_pinjam']) ?> s.d. <?= e($loan['tanggal_kembali']) ?></td>
                    <td data-label="Status"><span class="badge status-<?= e($loan['status']) ?>"><?= e(ucfirst($loan['status'])) ?></span></td>
                    <td data-label="Aksi" class="table-actions">
                        <?php if (is_admin() && $loan['status'] === 'diajukan'): ?>
                            <form method="post" action="/peminjaman/status.php">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $loan['id'] ?>">
                                <input type="hidden" name="status" value="disetujui">
                                <button class="btn small success" type="submit">Setujui</button>
                            </form>
                            <form method="post" action="/peminjaman/status.php">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $loan['id'] ?>">
                                <input type="hidden" name="status" value="ditolak">
                                <button class="btn small danger" type="submit">Tolak</button>
                            </form>
                        <?php endif; ?>

                        <?php if (is_admin() && $loan['status'] === 'disetujui'): ?>
                            <form method="post" action="/peminjaman/status.php">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $loan['id'] ?>">
                                <input type="hidden" name="status" value="dikembalikan">
                                <button class="btn small success" type="submit">Kembali</button>
                            </form>
                        <?php endif; ?>

                        <?php if (is_admin() || (!is_admin() && $loan['status'] === 'diajukan')): ?>
                            <form method="post" action="/peminjaman/delete.php" data-confirm="Hapus data peminjaman ini? Aksi ini tidak bisa dibatalkan.">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $loan['id'] ?>">
                                <button class="btn small danger" type="submit">Hapus</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$loans): ?>
                <tr><td colspan="6" class="empty">Belum ada data peminjaman.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
