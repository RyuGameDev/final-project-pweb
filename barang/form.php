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
        Kode Barang
        <input type="text" name="kode_barang" value="<?= e($data['kode_barang']) ?>" required>
    </label>
    <label>
        Nama Barang
        <input type="text" name="nama_barang" value="<?= e($data['nama_barang']) ?>" required>
    </label>
    <label>
        Kategori
        <input type="text" name="kategori" value="<?= e($data['kategori']) ?>" required>
    </label>
    <label>
        Stok
        <input type="number" name="stok" value="<?= e((string) $data['stok']) ?>" min="0" required>
    </label>
    <label>
        Kondisi
        <select name="kondisi" required>
            <?php foreach (['Baik', 'Rusak Ringan', 'Rusak Berat'] as $option): ?>
                <option value="<?= e($option) ?>" <?= $data['kondisi'] === $option ? 'selected' : '' ?>><?= e($option) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <div class="form-actions">
        <button class="btn primary" type="submit">Simpan</button>
        <a class="btn" href="/barang/index.php">Batal</a>
    </div>
</form>
