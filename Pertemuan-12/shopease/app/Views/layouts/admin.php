<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Admin — ShopEase') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url('assets/css/shopease.css') ?>" rel="stylesheet">
</head>
<body>
  <div class="se-admin-shell">
    <aside class="se-admin-sidebar" aria-label="Navigasi admin">
      <div class="mb-3 px-2">
        <a href="<?= site_url('/') ?>" class="se-brand">
          <span class="se-brand-mark" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>
            </svg>
          </span>
          <span>ShopEase Admin</span>
        </a>
      </div>

      <?php $role = $currentUser['role'] ?? ''; ?>
      <?php if ($role === 'administrator'): ?>
        <a href="<?= site_url('admin/dashboard') ?>" class="se-admin-link <?= uri_string() === 'admin/dashboard' ? 'active' : '' ?>">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
          <span>Dashboard Admin</span>
        </a>
        <a href="<?= site_url('admin/categories') ?>" class="se-admin-link <?= str_starts_with(uri_string(), 'admin/categories') ? 'active' : '' ?>">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"/></svg>
          <span>Kategori</span>
        </a>
        <a href="<?= site_url('admin/users') ?>" class="se-admin-link <?= str_starts_with(uri_string(), 'admin/users') ? 'active' : '' ?>">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          <span>Pengguna (RBAC)</span>
        </a>
      <?php elseif ($role === 'operator'): ?>
        <a href="<?= site_url('operator/dashboard') ?>" class="se-admin-link <?= uri_string() === 'operator/dashboard' ? 'active' : '' ?>">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
          <span>Dashboard Operator</span>
        </a>
      <?php endif; ?>

      <a href="<?= site_url('admin/products') ?>" class="se-admin-link <?= str_starts_with(uri_string(), 'admin/products') ? 'active' : '' ?>">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
        <span>Produk &amp; Stok</span>
      </a>

      <a href="<?= site_url('admin/orders') ?>" class="se-admin-link <?= str_starts_with(uri_string(), 'admin/orders') ? 'active' : '' ?>">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
        <span>Pesanan</span>
      </a>

      <div class="mt-auto pt-3 border-top" style="border-color:var(--se-border) !important;">
        <div class="px-2 mb-2">
          <div class="small fw-semibold"><?= esc($currentUser['name'] ?? '') ?></div>
          <div class="small text-muted text-capitalize"><?= esc($role) ?></div>
        </div>
        <a href="<?= site_url('/') ?>" class="se-admin-link mb-1">Lihat Toko</a>
        <form method="post" action="<?= site_url('logout') ?>" class="m-0">
          <?= csrf_field() ?>
          <button type="submit" class="se-btn se-btn-secondary se-btn-sm w-100">Keluar</button>
        </form>
      </div>
    </aside>

    <div class="p-4 p-lg-5" style="min-width:0;">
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
  </div>
</body>
</html>
