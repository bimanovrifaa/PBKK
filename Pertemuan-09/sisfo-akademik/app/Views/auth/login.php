<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Masuk — SISFO Akademik') ?></title>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url('assets/css/sisfo.css') ?>" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center p-3">
  <div class="sf-card p-4" style="width:100%;max-width:420px;">
    <div class="d-flex align-items-center gap-2 mb-3">
      <span class="sf-brand-mark" aria-hidden="true">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
      </span>
      <span class="fw-bold">SISFO Akademik</span>
    </div>
    <h1 class="h4 mb-1">Masuk Portal Akademik</h1>
    <p class="text-muted small mb-4">Kelola Jurusan, Prodi, Mahasiswa, KRS, Input Nilai, KHS, dan Transkrip.</p>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert border small mb-3" style="background:var(--sf-crimson-tint);border-color:#fecdd3 !important;color:var(--sf-crimson);"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert border small mb-3" style="background:var(--sf-accent-tint);border-color:var(--sf-accent-border) !important;color:var(--sf-accent);"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('login') ?>">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label for="username" class="form-label">Username atau Email</label>
        <input type="text" id="username" name="username" value="<?= old('username', 'admin') ?>" class="form-control" required>
      </div>
      <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="sf-btn sf-btn-primary w-100">Masuk</button>
    </form>

    <div class="mt-3 p-2 rounded sf-mono small text-muted" style="background:var(--sf-subtle);font-size:0.75rem;">
      Demo: admin / password123
    </div>
  </div>
</body>
</html>
