<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="text-center mb-4">
                    <h3 class="fw-bold mb-1">Daftar Akun Customer</h3>
                    <p class="text-muted small">Pesan tiket event favoritmu dengan mudah dan aman.</p>
                </div>

                <form action="<?= base_url('/auth/register') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="phone" class="form-control" value="<?= old('phone') ?>" placeholder="0812xxxxxxxx" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Password</label>
                        <input type="password" name="password" class="form-control" minlength="6" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-medium">Konfirmasi Password</label>
                        <input type="password" name="password_confirm" class="form-control" minlength="6" required>
                    </div>
                    <button type="submit" class="btn btn-tiketin w-100 py-2">Daftar Sekarang</button>
                </form>

                <div class="text-center small mt-3">
                    Sudah punya akun? <a href="<?= base_url('/login') ?>" class="fw-semibold text-decoration-none">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
