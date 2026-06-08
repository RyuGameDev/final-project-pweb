<?php
require_once __DIR__ . '/../includes/init.php';
require_login();

if (!request_method_is('POST')) {
    redirect('/peminjaman/index.php');
}

verify_csrf();

$id = (int) ($_POST['id'] ?? 0);

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare('SELECT user_id, barang_id, jumlah, status FROM peminjaman WHERE id = ? FOR UPDATE');
    $stmt->execute([$id]);
    $loan = $stmt->fetch();

    if (!$loan) {
        throw new RuntimeException('Data peminjaman tidak ditemukan.');
    }

    if (!is_admin() && ((int) $loan['user_id'] !== current_user()['id'] || $loan['status'] !== 'diajukan')) {
        throw new RuntimeException('Anda tidak memiliki akses menghapus data ini.');
    }

    if (is_admin() && $loan['status'] === 'disetujui') {
        $stmt = $pdo->prepare('UPDATE barang SET stok = stok + ? WHERE id = ?');
        $stmt->execute([(int) $loan['jumlah'], (int) $loan['barang_id']]);
    }

    $stmt = $pdo->prepare('DELETE FROM peminjaman WHERE id = ?');
    $stmt->execute([$id]);

    $pdo->commit();
    set_flash('success', 'Data peminjaman berhasil dihapus.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    set_flash('error', $e->getMessage());
}

redirect('/peminjaman/index.php');
