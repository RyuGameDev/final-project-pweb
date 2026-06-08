<?php
require_once __DIR__ . '/includes/init.php';
require_login();

$totalBarang = (int) $pdo->query('SELECT COUNT(*) FROM barang')->fetchColumn();

if (is_admin()) {
    $totalPeminjaman = (int) $pdo->query('SELECT COUNT(*) FROM peminjaman')->fetchColumn();
    $menunggu = (int) $pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status = 'diajukan'")->fetchColumn();
} else {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM peminjaman WHERE user_id = ?');
    $stmt->execute([current_user()['id']]);
    $totalPeminjaman = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM peminjaman WHERE user_id = ? AND status = 'diajukan'");
    $stmt->execute([current_user()['id']]);
    $menunggu = (int) $stmt->fetchColumn();
}

$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-head">
    <div>
        <h1>Dashboard</h1>
        <p class="muted">Ringkasan operasional untuk <?= e(current_user()['nama']) ?>.</p>
    </div>
</section>

<section class="stats-grid">
    <article class="stat-card">
        <span>Total Barang</span>
        <strong><?= $totalBarang ?></strong>
    </article>
    <article class="stat-card">
        <span>Total Peminjaman</span>
        <strong><?= $totalPeminjaman ?></strong>
    </article>
    <article class="stat-card">
        <span>Menunggu Persetujuan</span>
        <strong><?= $menunggu ?></strong>
    </article>
</section>

<section class="actions-grid">
    <?php if (is_admin()): ?>
        <a class="action-link" href="/barang/index.php">Kelola Data Barang</a>
    <?php endif; ?>
    <a class="action-link" href="/peminjaman/index.php">Lihat Peminjaman</a>
    <a class="action-link" href="/peminjaman/create.php">Ajukan Peminjaman</a>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
