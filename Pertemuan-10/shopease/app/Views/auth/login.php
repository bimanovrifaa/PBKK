<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center py-4">
  <div class="col-12 col-md-7 col-lg-5">
    <div class="se-card se-card-pad">
      <h1 class="h4 mb-1">Masuk ke ShopEase</h1>
      <p class="text-muted small mb-4">Gunakan akun pelanggan, operator, atau administrator Anda.</p>

      <form method="post" action="<?= site_url('login') ?>">
        <?= csrf_field() ?>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email" value="<?= old('email') ?>" class="form-control" autocomplete="email" required>
        </div>

        <div class="mb-4">
          <label for="password" class="form-label">Password</label>
          <input type="password" id="password" name="password" class="form-control" autocomplete="current-password" required>
        </div>

        <button type="submit" class="se-btn se-btn-primary w-100">Masuk</button>
      </form>

      <div class="mt-4 pt-3 border-top small text-muted" style="border-color:var(--se-border) !important;">
        <div class="mb-2">Belum punya akun? <a href="<?= site_url('register') ?>" style="color:var(--se-accent);font-weight:600;">Daftar sekarang</a></div>
        <div class="p-2 rounded se-mono" style="background:var(--se-subtle);font-size:0.75rem;">
          Demo (pass: password123)<br>
          Admin: admin@shopease.local<br>
          Operator: operator@shopease.local<br>
          Customer: bima@shopease.local
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
