<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center py-4">
  <div class="col-12 col-md-7 col-lg-5">
    <div class="se-card se-card-pad">
      <h1 class="h4 mb-1">Buat Akun Customer</h1>
      <p class="text-muted small mb-4">Daftar untuk menyimpan keranjang, checkout, dan melacak pesanan.</p>

      <form method="post" action="<?= site_url('register') ?>">
        <?= csrf_field() ?>

        <div class="mb-3">
          <label for="name" class="form-label">Nama Lengkap</label>
          <input type="text" id="name" name="name" value="<?= old('name') ?>" class="form-control" autocomplete="name" required>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" id="email" name="email" value="<?= old('email') ?>" class="form-control" autocomplete="email" required>
        </div>

        <div class="mb-3">
          <label for="phone" class="form-label">Nomor Telepon (opsional)</label>
          <input type="text" id="phone" name="phone" value="<?= old('phone') ?>" class="form-control" autocomplete="tel">
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password (minimal 8 karakter)</label>
          <input type="password" id="password" name="password" class="form-control" autocomplete="new-password" required>
        </div>

        <div class="mb-4">
          <label for="password_confirm" class="form-label">Konfirmasi Password</label>
          <input type="password" id="password_confirm" name="password_confirm" class="form-control" autocomplete="new-password" required>
        </div>

        <button type="submit" class="se-btn se-btn-primary w-100">Daftar Akun</button>
      </form>

      <div class="mt-3 text-center small text-muted">
        Sudah punya akun? <a href="<?= site_url('login') ?>" style="color:var(--se-accent);font-weight:600;">Masuk</a>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
