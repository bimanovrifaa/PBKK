<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Toko Online') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url('assets/css/toko.css') ?>" rel="stylesheet">
</head>
<body>
  <div class="tk-shell">
    <aside class="tk-sidebar" aria-label="Navigasi toko">
      <a href="<?= site_url('/') ?>" class="tk-brand">
        <span class="tk-brand-mark" aria-hidden="true">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        </span>
        <span>Toko Online</span>
      </a>

      <?php $u = uri_string(); $kat = $activeKat ?? ''; ?>
      <a href="<?= site_url('/') ?>" class="tk-nav-link <?= ($u === '' && $kat === '') ? 'active' : '' ?>">Semua Barang</a>

      <?php if (! empty($kategoriList)): ?>
        <div class="tk-nav-label">Kategori</div>
        <?php foreach ($kategoriList as $k): ?>
          <a href="<?= site_url('/?kategori=' . urlencode($k)) ?>" class="tk-nav-link <?= $kat === $k ? 'active' : '' ?>"><?= esc($k) ?></a>
        <?php endforeach; ?>
      <?php endif; ?>

      <div class="tk-nav-label">Belanja</div>
      <a href="<?= site_url('keranjang') ?>" class="tk-nav-link <?= $u === 'keranjang' ? 'active' : '' ?>">
        <span>Keranjang</span>
        <span class="tk-mono small px-2 rounded" style="background:var(--tk-accent-tint);color:var(--tk-accent);"><?= (int) ($cartCount ?? 0) ?></span>
      </a>

      <?php if ((int) session()->get('toko_role_id') === 1): ?>
        <div class="tk-nav-label">Admin</div>
        <a href="<?= site_url('admin/barang') ?>" class="tk-nav-link <?= str_starts_with($u, 'admin/barang') ? 'active' : '' ?>">Data Barang</a>
        <a href="<?= site_url('admin/invoice') ?>" class="tk-nav-link <?= str_starts_with($u, 'admin/invoice') ? 'active' : '' ?>">Invoice Pesanan</a>
      <?php endif; ?>

      <div class="mt-auto pt-3 border-top" style="border-color:var(--tk-border) !important;">
        <?php if (session()->get('toko_logged_in')): ?>
          <div class="px-2 mb-2">
            <div class="small fw-semibold"><?= esc(session()->get('toko_nama')) ?></div>
            <div class="small text-muted"><?= (int) session()->get('toko_role_id') === 1 ? 'Administrator' : 'Customer' ?></div>
          </div>
          <form method="post" action="<?= site_url('logout') ?>">
            <?= csrf_field() ?>
            <button type="submit" class="tk-btn tk-btn-secondary tk-btn-sm w-100">Keluar</button>
          </form>
        <?php else: ?>
          <div class="d-grid gap-2">
            <a href="<?= site_url('login') ?>" class="tk-btn tk-btn-primary tk-btn-sm">Masuk</a>
            <a href="<?= site_url('register') ?>" class="tk-btn tk-btn-secondary tk-btn-sm">Daftar</a>
          </div>
        <?php endif; ?>
      </div>
    </aside>

    <main class="p-4 p-lg-5" style="min-width:0;">
      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert border mb-4" style="background:var(--tk-emerald-tint);border-color:#a7f3d0 !important;color:var(--tk-emerald);"><?= esc(session()->getFlashdata('success')) ?></div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert border mb-4" style="background:var(--tk-crimson-tint);border-color:#fecdd3 !important;color:var(--tk-crimson);"><?= esc(session()->getFlashdata('error')) ?></div>
      <?php endif; ?>

      <?= $this->renderSection('content') ?>
    </main>
  </div>
</body>
</html>
