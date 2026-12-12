<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'SISFO Akademik') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url('assets/css/sisfo.css') ?>" rel="stylesheet">
</head>
<body>
  <div class="sf-shell">
    <aside class="sf-sidebar" aria-label="Menu akademik">
      <a href="<?= site_url('/') ?>" class="sf-brand">
        <span class="sf-brand-mark" aria-hidden="true">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        </span>
        <span>SISFO Akademik</span>
      </a>

      <?php $u = uri_string(); ?>
      <a href="<?= site_url('/') ?>" class="sf-nav-link <?= $u === '' ? 'active' : '' ?>">Dashboard</a>

      <div class="sf-nav-group">Master Data</div>
      <a href="<?= site_url('jurusan') ?>" class="sf-nav-link <?= $u === 'jurusan' ? 'active' : '' ?>">Jurusan</a>
      <a href="<?= site_url('prodi') ?>" class="sf-nav-link <?= $u === 'prodi' ? 'active' : '' ?>">Program Studi</a>
      <a href="<?= site_url('matakuliah') ?>" class="sf-nav-link <?= $u === 'matakuliah' ? 'active' : '' ?>">Mata Kuliah</a>
      <a href="<?= site_url('mahasiswa') ?>" class="sf-nav-link <?= $u === 'mahasiswa' ? 'active' : '' ?>">Mahasiswa</a>
      <a href="<?= site_url('dosen') ?>" class="sf-nav-link <?= $u === 'dosen' ? 'active' : '' ?>">Dosen</a>
      <a href="<?= site_url('tahun-akademik') ?>" class="sf-nav-link <?= $u === 'tahun-akademik' ? 'active' : '' ?>">Tahun Akademik</a>

      <div class="sf-nav-group">Akademik</div>
      <a href="<?= site_url('krs') ?>" class="sf-nav-link <?= $u === 'krs' ? 'active' : '' ?>">KRS</a>
      <a href="<?= site_url('nilai') ?>" class="sf-nav-link <?= $u === 'nilai' ? 'active' : '' ?>">Input Nilai</a>
      <a href="<?= site_url('khs') ?>" class="sf-nav-link <?= $u === 'khs' ? 'active' : '' ?>">KHS</a>
      <a href="<?= site_url('transkrip') ?>" class="sf-nav-link <?= $u === 'transkrip' ? 'active' : '' ?>">Transkrip Nilai</a>

      <div class="mt-auto pt-3 border-top" style="border-color:var(--sf-border) !important;">
        <div class="px-2 mb-2">
          <div class="small fw-semibold"><?= esc(session()->get('sisfo_name')) ?></div>
          <div class="small text-muted text-capitalize"><?= esc(session()->get('sisfo_level')) ?></div>
        </div>
        <form method="post" action="<?= site_url('logout') ?>">
          <?= csrf_field() ?>
          <button type="submit" class="sf-btn sf-btn-secondary sf-btn-sm w-100">Keluar</button>
        </form>
      </div>
    </aside>

    <main class="p-4 p-lg-5" style="min-width:0;">
      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert border mb-4" style="background:var(--sf-accent-tint);border-color:var(--sf-accent-border) !important;color:var(--sf-accent);" role="alert">
          <?= esc(session()->getFlashdata('success')) ?>
        </div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert border mb-4" style="background:var(--sf-crimson-tint);border-color:#fecdd3 !important;color:var(--sf-crimson);" role="alert">
          <?= esc(session()->getFlashdata('error')) ?>
        </div>
      <?php endif; ?>

      <?= $this->renderSection('content') ?>
    </main>
  </div>
</body>
</html>
