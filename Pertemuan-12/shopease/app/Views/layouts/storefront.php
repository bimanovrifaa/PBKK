<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'ShopEase') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url('assets/css/shopease.css') ?>" rel="stylesheet">
</head>
<body>
  <header class="se-navbar">
    <div class="container py-2">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-4">
          <a href="<?= site_url('/') ?>" class="se-brand">
            <span class="se-brand-mark" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>
              </svg>
            </span>
            <span>ShopEase</span>
          </a>

          <nav class="d-none d-md-flex align-items-center gap-1" aria-label="Navigasi utama">
            <a href="<?= site_url('/') ?>" class="se-nav-link <?= uri_string() === '' ? 'active' : '' ?>">Beranda</a>
            <a href="<?= site_url('catalog') ?>" class="se-nav-link <?= str_starts_with(uri_string(), 'catalog') ? 'active' : '' ?>">Katalog</a>
            <?php if (! empty($currentUser) && $currentUser['role'] === 'customer'): ?>
              <a href="<?= site_url('customer/dashboard') ?>" class="se-nav-link <?= uri_string() === 'customer/dashboard' ? 'active' : '' ?>">Dashboard</a>
              <a href="<?= site_url('orders') ?>" class="se-nav-link <?= str_starts_with(uri_string(), 'orders') ? 'active' : '' ?>">Pesanan Saya</a>
            <?php elseif (! empty($currentUser)): ?>
              <a href="<?= site_url($currentUser['role'] === 'administrator' ? 'admin/dashboard' : 'operator/dashboard') ?>" class="se-nav-link">Panel <?= ucfirst(esc($currentUser['role'])) ?></a>
            <?php endif; ?>
          </nav>
        </div>

        <div class="d-flex align-items-center gap-2">
          <?php if (! empty($currentUser) && $currentUser['role'] === 'customer'): ?>
            <a href="<?= site_url('cart') ?>" class="se-btn se-btn-secondary se-btn-sm" aria-label="Keranjang belanja">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
              </svg>
              <span>Keranjang</span>
              <span class="se-mono px-1.5 rounded" style="background:var(--se-accent-tint);color:var(--se-accent);"><?= (int) ($cartCount ?? 0) ?></span>
            </a>
          <?php endif; ?>

          <?php if (! empty($currentUser)): ?>
            <a href="<?= site_url('profile') ?>" class="se-nav-link d-none d-sm-inline"><?= esc($currentUser['name']) ?></a>
            <form method="post" action="<?= site_url('logout') ?>" class="m-0">
              <?= csrf_field() ?>
              <button type="submit" class="se-btn se-btn-secondary se-btn-sm">Keluar</button>
            </form>
          <?php else: ?>
            <a href="<?= site_url('login') ?>" class="se-btn se-btn-secondary se-btn-sm">Masuk</a>
            <a href="<?= site_url('register') ?>" class="se-btn se-btn-primary se-btn-sm">Daftar</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </header>

  <main class="py-4">
    <div class="container">
      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert border mb-4" style="background:var(--se-emerald-tint);border-color:#a7f3d0 !important;color:var(--se-emerald);" role="alert">
          <?= esc(session()->getFlashdata('success')) ?>
        </div>
      <?php endif; ?>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert border mb-4" style="background:var(--se-crimson-tint);border-color:#fecdd3 !important;color:var(--se-crimson);" role="alert">
          <?= esc(session()->getFlashdata('error')) ?>
        </div>
      <?php endif; ?>

      <?php $errors = session()->getFlashdata('errors'); ?>
      <?php if (is_array($errors) && ! empty($errors)): ?>
        <div class="alert border mb-4" style="background:var(--se-crimson-tint);border-color:#fecdd3 !important;color:var(--se-crimson);" role="alert">
          <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
              <li><?= esc($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?= $this->renderSection('content') ?>
    </div>
  </main>

  <footer class="se-footer py-4 mt-5">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
      <span>ShopEase — Toko Online Berbasis CodeIgniter 4</span>
      <span class="se-mono">IDR · PBKK Pertemuan 12 (Product Management &amp; CRUD)</span>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
