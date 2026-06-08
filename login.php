<?php
require_once __DIR__ . '/includes/init.php';

if (current_user()) {
    redirect('/dashboard.php');
}

$errors = [];
$username = '';

if (request_method_is('POST')) {
    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $errors = validate_required($_POST, [
        'username' => 'Username',
        'password' => 'Password',
    ]);

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id, nama, username, password, role FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'nama' => $user['nama'],
                'username' => $user['username'],
                'role' => $user['role'],
            ];
            redirect('/dashboard.php');
        }

        $errors[] = 'Username atau password salah.';
    }
}

$pageTitle = 'Login';
require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-card">
    <h1>Masuk ke Sistem</h1>
    <p class="muted">Kelola pengajuan, stok, dan pengembalian barang dalam satu panel.</p>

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
            Username
            <input type="text" name="username" value="<?= e($username) ?>" autocomplete="username" required>
        </label>
        <label>
            Password
            <input type="password" name="password" autocomplete="current-password" required>
        </label>
        <button class="btn primary" type="submit">Masuk ke Dashboard</button>
    </form>

    <div class="demo-box">
        <strong>Akun demo</strong>
        <span>Admin: admin / admin123</span>
        <span>User: user / user123</span>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
