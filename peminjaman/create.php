<?php
require_once __DIR__ . '/../includes/init.php';
require_login();

$items = $pdo->query("SELECT id, kode_barang, nama_barang, stok FROM barang WHERE stok > 0 AND kondisi <> 'Rusak Berat' ORDER BY nama_barang")->fetchAll();
$errors = [];
$data = [
    'barang_id' => '',
    'jumlah' => '1',
    'tanggal_pinjam' => date('Y-m-d'),
    'tanggal_kembali' => date('Y-m-d', strtotime('+1 day')),
    'keperluan' => '',
];

if (request_method_is('POST')) {
    verify_csrf();
    $data = [
        'barang_id' => trim($_POST['barang_id'] ?? ''),
        'jumlah' => trim($_POST['jumlah'] ?? ''),
        'tanggal_pinjam' => trim($_POST['tanggal_pinjam'] ?? ''),
        'tanggal_kembali' => trim($_POST['tanggal_kembali'] ?? ''),
        'keperluan' => trim($_POST['keperluan'] ?? ''),
    ];

    $errors = validate_required($data, [
        'barang_id' => 'Barang',
        'jumlah' => 'Jumlah',
        'tanggal_pinjam' => 'Tanggal pinjam',
        'tanggal_kembali' => 'Tanggal kembali',
        'keperluan' => 'Keperluan',
    ]);

    if ($data['jumlah'] !== '' && (!ctype_digit($data['jumlah']) || (int) $data['jumlah'] < 1)) {
        $errors[] = 'Jumlah harus berupa angka minimal 1.';
    }

    if ($data['tanggal_pinjam'] !== '' && $data['tanggal_kembali'] !== '' && $data['tanggal_kembali'] < $data['tanggal_pinjam']) {
        $errors[] = 'Tanggal kembali tidak boleh lebih awal dari tanggal pinjam.';
    }

    $stmt = $pdo->prepare('SELECT stok FROM barang WHERE id = ?');
    $stmt->execute([(int) $data['barang_id']]);
    $stock = $stmt->fetchColumn();

    if ($stock === false) {
        $errors[] = 'Barang tidak ditemukan.';
    } elseif ((int) $data['jumlah'] > (int) $stock) {
        $errors[] = 'Jumlah pinjam melebihi stok tersedia.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO peminjaman (user_id, barang_id, jumlah, tanggal_pinjam, tanggal_kembali, keperluan, status)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            current_user()['id'],
            (int) $data['barang_id'],
            (int) $data['jumlah'],
            $data['tanggal_pinjam'],
            $data['tanggal_kembali'],
            $data['keperluan'],
            'diajukan',
        ]);
        set_flash('success', 'Pengajuan peminjaman berhasil dibuat.');
        redirect('/peminjaman/index.php');
    }
}

$pageTitle = 'Ajukan Peminjaman';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="form-card">
    <h1>Ajukan Peminjaman</h1>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" class="form">
        <?= csrf_field() ?>
        <label>
            Barang
            <select name="barang_id" required>
                <option value="">Pilih barang</option>
                <?php foreach ($items as $item): ?>
                    <option value="<?= (int) $item['id'] ?>" <?= (int) $data['barang_id'] === (int) $item['id'] ? 'selected' : '' ?>>
                        <?= e($item['kode_barang'] . ' - ' . $item['nama_barang'] . ' (stok ' . $item['stok'] . ')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Jumlah
            <input type="number" name="jumlah" value="<?= e($data['jumlah']) ?>" min="1" required>
        </label>
        <div class="form-grid">
            <label>
                Tanggal Pinjam
                <input type="date" name="tanggal_pinjam" value="<?= e($data['tanggal_pinjam']) ?>" required>
            </label>
            <label>
                Tanggal Kembali
                <input type="date" name="tanggal_kembali" value="<?= e($data['tanggal_kembali']) ?>" required>
            </label>
        </div>
        <label>
            Keperluan
            <textarea name="keperluan" rows="4" required><?= e($data['keperluan']) ?></textarea>
        </label>
        <div class="form-actions">
            <button class="btn primary" type="submit">Simpan Pengajuan</button>
            <a class="btn" href="/peminjaman/index.php">Batal</a>
        </div>
    </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
