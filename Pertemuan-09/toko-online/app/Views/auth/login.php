<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="mx-auto py-4" style="max-width:420px;">
  <div class="tk-card p-4">
    <h1 class="h4 mb-1">Masuk ke Toko Online</h1>
    <p class="text-muted small mb-4">Masuk untuk melanjutkan checkout atau mengelola barang sebagai admin.</p>

    <form method="post" action="<?= site_url('login') ?>">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" id="username" name="username" value="<?= old('username') ?>" class="form-control" required>
      </div>
      <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="tk-btn tk-btn-primary w-100">Masuk</button>
    </form>

    <div class="mt-3 pt-3 border-top small text-muted" style="border-color:var(--tk-border) !important;">
      <div class="mb-2">Belum punya akun? <a href="<?= site_url('register') ?>" style="color:var(--tk-accent);font-weight:600;">Daftar</a></div>
      <div class="p-2 rounded tk-mono" style="background:var(--tk-subtle);font-size:0.75rem;">
        Demo (pass: password123)<br>Admin: admin | Customer: bima
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
