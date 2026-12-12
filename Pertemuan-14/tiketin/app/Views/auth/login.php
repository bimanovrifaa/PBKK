<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container container-zine py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card grunge-tape p-4 p-md-5 zine-reveal">
                <div class="mb-4 pb-3" style="border-bottom: 2px dashed var(--grunge-black);">
                    <span class="stamp-tag mb-2">ACCESS PASS</span>
                    <h1 class="h3 fw-bold mb-1">Masuk ke TIKETIN</h1>
                    <p class="small mb-0" style="color: var(--grunge-grey);">Kelola pesanan tiket, acara, atau validasi QR Code.</p>
                </div>

                <form action="<?= base_url('/auth/login') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label">Email</label>
                        <input type="email" name="email" id="loginEmail" class="form-control" autocomplete="email" value="<?= old('email') ?>" required autofocus>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="loginPassword" class="form-label">Password</label>
                            <a href="<?= base_url('/forgot-password') ?>" class="small">Lupa password?</a>
                        </div>
                        <input type="password" name="password" id="loginPassword" class="form-control" autocomplete="current-password" required>
                    </div>
                    <button type="submit" class="btn btn-tiketin w-100 py-2 mb-3">Masuk</button>
                </form>

                <div class="text-center small mb-3">
                    Belum punya akun? <a href="<?= base_url('/register') ?>" class="fw-bold">Daftar sekarang</a>
                </div>

                <div class="pt-3" style="border-top: 1.5px dashed var(--grunge-black);">
                    <div class="small fw-bold mb-2 text-center" style="color: var(--grunge-grey);">Akun Demo Cepat (password: <code>password123</code>)</div>
                    <div class="row g-2">
                        <div class="col-6">
                            <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="fillDemo('customer@tiketin.id')">Customer</button>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="fillDemo('organizer@tiketin.id')">Organizer</button>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="fillDemo('officer@tiketin.id')">Ticket Officer</button>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="fillDemo('admin@tiketin.id')">Super Admin</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function fillDemo(email) {
    document.getElementById('loginEmail').value = email;
    document.getElementById('loginPassword').value = 'password123';
}
</script>
<?= $this->endSection() ?>
