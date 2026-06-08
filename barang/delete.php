<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();

if (!request_method_is('POST')) {
    redirect('/barang/index.php');
}

verify_csrf();

$id = (int) ($_POST['id'] ?? 0);
$stmt = $pdo->prepare('DELETE FROM barang WHERE id = ?');
$stmt->execute([$id]);

set_flash('success', 'Data barang berhasil dihapus.');
redirect('/barang/index.php');
