<?php
require_once __DIR__ . '/../includes/init.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM barang WHERE id = ?');
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    set_flash('error', 'Data barang tidak ditemukan.');
    redirect('/barang/index.php');
}

$errors = [];
$data = $item;

if (request_method_is('POST')) {
    verify_csrf();
    $data = [
        'kode_barang' => strtoupper(trim($_POST['kode_barang'] ?? '')),
        'nama_barang' => trim($_POST['nama_barang'] ?? ''),
        'kategori' => trim($_POST['kategori'] ?? ''),
        'stok' => trim($_POST['stok'] ?? ''),
        'kondisi' => trim($_POST['kondisi'] ?? ''),
    ];

    $errors = validate_required($data, [
        'kode_barang' => 'Kode barang',
        'nama_barang' => 'Nama barang',
        'kategori' => 'Kategori',
        'stok' => 'Stok',
        'kondisi' => 'Kondisi',
    ]);

    if ($data['stok'] !== '' && (!ctype_digit($data['stok']) || (int) $data['stok'] < 0)) {
        $errors[] = 'Stok harus berupa angka 0 atau lebih.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE barang SET kode_barang = ?, nama_barang = ?, kategori = ?, stok = ?, kondisi = ? WHERE id = ?');
        $stmt->execute([$data['kode_barang'], $data['nama_barang'], $data['kategori'], (int) $data['stok'], $data['kondisi'], $id]);
        set_flash('success', 'Data barang berhasil diperbarui.');
        redirect('/barang/index.php');
    }
}

$pageTitle = 'Edit Barang';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="form-card">
    <h1>Edit Barang</h1>
    <?php require __DIR__ . '/form.php'; ?>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
