<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
  <div>
    <h1 class="h3 mb-1">Profil &amp; Keamanan Akun</h1>
    <p class="text-muted small mb-0">Kelola identitas akun, peran akses, dan pembaruan kata sandi.</p>
  </div>
  <span class="se-status se-status-active text-capitalize"><?= esc($user['role'] ?? '') ?></span>
</div>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="se-card se-card-pad">
      <h2 class="h6 mb-3">Informasi Dasar</h2>
      <form method="post" action="<?= site_url('profile/update') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label for="email" class="form-label">Email (kredensial login)</label>
          <input type="email" id="email" value="<?= esc($user['email'] ?? '') ?>" class="form-control se-mono" disabled>
        </div>
        <div class="mb-3">
          <label for="name" class="form-label">Nama Lengkap</label>
          <input type="text" id="name" name="name" value="<?= old('name', $user['name'] ?? '') ?>" class="form-control" required>
        </div>
        <div class="mb-4">
          <label for="phone" class="form-label">Nomor Telepon</label>
          <input type="text" id="phone" name="phone" value="<?= old('phone', $user['phone'] ?? '') ?>" class="form-control se-mono">
        </div>
        <button type="submit" class="se-btn se-btn-primary">Simpan Profil</button>
      </form>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="se-card se-card-pad">
      <h2 class="h6 mb-3">Ubah Password (Bcrypt Hash)</h2>
      <form method="post" action="<?= site_url('profile/password') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label for="current_password" class="form-label">Password Saat Ini</label>
          <input type="password" id="current_password" name="current_password" class="form-control" autocomplete="current-password" required>
        </div>
        <div class="mb-3">
          <label for="new_password" class="form-label">Password Baru (minimal 8 karakter)</label>
          <input type="password" id="new_password" name="new_password" class="form-control" autocomplete="new-password" required>
        </div>
        <div class="mb-4">
          <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
          <input type="password" id="confirm_password" name="confirm_password" class="form-control" autocomplete="new-password" required>
        </div>
        <button type="submit" class="se-btn se-btn-secondary">Perbarui Password</button>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
