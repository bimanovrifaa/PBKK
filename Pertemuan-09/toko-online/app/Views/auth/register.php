<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="mx-auto py-4" style="max-width:420px;">
  <div class="tk-card p-4">
    <h1 class="h4 mb-1">Registrasi Pelanggan</h1>
    <p class="text-muted small mb-4">Buat akun baru untuk mulai berbelanja.</p>

    <form method="post" action="<?= site_url('register') ?>">
      <?= csrf_field() ?>
      <div class="mb-3"><label for="nama" class="form-label">Nama Lengkap</label><input type="text" id="nama" name="nama" value="<?= old('nama') ?>" class="form-control" required></div>
      <div class="mb-3"><label for="username" class="form-label">Username</label><input type="text" id="username" name="username" value="<?= old('username') ?>" class="form-control" required></div>
      <div class="mb-4"><label for="password" class="form-label">Password (min 6 karakter)</label><input type="password" id="password" name="password" class="form-control" required></div>
      <button type="submit" class="tk-btn tk-btn-primary w-100">Daftar</button>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
