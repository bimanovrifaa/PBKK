<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h4 class="fw-bold mb-2">Lupa Password</h4>
                <p class="text-muted small mb-4">Masukkan email akun Anda untuk membuat token reset password.</p>
                <form action="<?= base_url('/forgot-password') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Email Terdaftar</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-tiketin w-100">Buat Link Reset</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
