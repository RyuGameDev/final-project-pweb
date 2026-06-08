<?php
$pageTitle = $pageTitle ?? 'Sistem Peminjaman Barang';
$flash = get_flash();
$user = current_user();
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$assetVersion = (string) max(
    filemtime(__DIR__ . '/../assets/css/style.css') ?: time(),
    filemtime(__DIR__ . '/../assets/js/app.js') ?: time()
);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <style>
        .confirm-modal[hidden]{display:none!important}
        .sidebar{position:fixed;inset:0 auto 0 0;transform:translateX(-106%)}
        .sidebar-open .sidebar{transform:translateX(0)}
    </style>
    <link rel="stylesheet" href="/assets/css/style.css?v=<?= e($assetVersion) ?>">
</head>
<body class="<?= $user ? 'app-body' : 'auth-body' ?>">
    <?php if ($user): ?>
        <div class="app-shell">
            <aside class="sidebar" aria-label="Menu utama">
                <a class="brand" href="/dashboard.php">
                    <span class="brand-mark">P</span>
                    <span>
                        <strong>PinjamBarang</strong>
                        <small>Sistem operasional barang</small>
                    </span>
                </a>
                <nav class="side-nav">
                    <a class="<?= $currentPath === '/dashboard.php' ? 'active' : '' ?>" href="/dashboard.php">
                        <span class="nav-icon nav-dashboard"></span>
                        Dashboard
                    </a>
                    <?php if (is_admin()): ?>
                        <a class="<?= str_starts_with($currentPath, '/barang/') ? 'active' : '' ?>" href="/barang/index.php">
                            <span class="nav-icon nav-box"></span>
                            Data Barang
                        </a>
                    <?php endif; ?>
                    <a class="<?= str_starts_with($currentPath, '/peminjaman/') ? 'active' : '' ?>" href="/peminjaman/index.php">
                        <span class="nav-icon nav-loan"></span>
                        Peminjaman
                    </a>
                </nav>
                <div class="sidebar-footer">
                    <span class="user-avatar"><?= e(strtoupper(substr($user['nama'], 0, 1))) ?></span>
                    <div>
                        <strong><?= e($user['nama']) ?></strong>
                        <small><?= e($user['role']) ?></small>
                    </div>
                </div>
            </aside>
            <div class="main-panel">
                <header class="topbar">
                    <div class="topbar-left">
                        <button class="menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" data-sidebar-toggle>
                            <span></span>
                            <span></span>
                            <span></span>
                        </button>
                        <div class="topbar-title">
                            <span class="eyebrow">Sistem Peminjaman Barang</span>
                            <strong><?= e($pageTitle) ?></strong>
                        </div>
                    </div>
                    <div class="topbar-actions">
                        <span class="role-pill"><?= e($user['role']) ?></span>
                        <a class="btn ghost" href="/logout.php">Logout</a>
                    </div>
                </header>
                <main class="container">
                <button class="sidebar-backdrop" type="button" aria-label="Tutup menu" data-sidebar-close></button>
    <?php else: ?>
        <main class="auth-shell">
    <?php endif; ?>
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>
