<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();

if (!request_method_is('POST')) {
    redirect('/peminjaman/index.php');
}

verify_csrf();

$id = (int) ($_POST['id'] ?? 0);
$newStatus = $_POST['status'] ?? '';
$allowed = ['disetujui', 'ditolak', 'dikembalikan'];

if (!in_array($newStatus, $allowed, true)) {
    set_flash('error', 'Status tidak valid.');
    redirect('/peminjaman/index.php');
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        'SELECT p.*, b.stok
         FROM peminjaman p
         JOIN barang b ON p.barang_id = b.id
         WHERE p.id = ?
         FOR UPDATE'
    );
    $stmt->execute([$id]);
    $loan = $stmt->fetch();

    if (!$loan) {
        throw new RuntimeException('Data peminjaman tidak ditemukan.');
    }

    if ($newStatus === 'disetujui') {
        if ($loan['status'] !== 'diajukan') {
            throw new RuntimeException('Hanya pengajuan baru yang dapat disetujui.');
        }
        if ((int) $loan['jumlah'] > (int) $loan['stok']) {
            throw new RuntimeException('Stok barang tidak mencukupi.');
        }
        $stmt = $pdo->prepare('UPDATE barang SET stok = stok - ? WHERE id = ?');
        $stmt->execute([(int) $loan['jumlah'], (int) $loan['barang_id']]);
    }

    if ($newStatus === 'ditolak' && $loan['status'] !== 'diajukan') {
        throw new RuntimeException('Hanya pengajuan baru yang dapat ditolak.');
    }

    if ($newStatus === 'dikembalikan') {
        if ($loan['status'] !== 'disetujui') {
            throw new RuntimeException('Hanya pinjaman disetujui yang dapat dikembalikan.');
        }
        $stmt = $pdo->prepare('UPDATE barang SET stok = stok + ? WHERE id = ?');
        $stmt->execute([(int) $loan['jumlah'], (int) $loan['barang_id']]);
    }

    $stmt = $pdo->prepare('UPDATE peminjaman SET status = ? WHERE id = ?');
    $stmt->execute([$newStatus, $id]);

    $pdo->commit();
    set_flash('success', 'Status peminjaman berhasil diperbarui.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    set_flash('error', $e->getMessage());
}

redirect('/peminjaman/index.php');
