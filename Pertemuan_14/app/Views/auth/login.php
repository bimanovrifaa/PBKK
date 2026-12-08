<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="text-center mb-4">
                    <div class="badge bg-primary p-3 rounded-4 mb-2"><i class="bi bi-ticket-perforated-fill fs-4"></i></div>
                    <h3 class="fw-bold mb-1">Masuk ke TIKETIN</h3>
                    <p class="text-muted small">Kelola pesanan tiket, acara, atau validasi QR Code.</p>
                </div>

                <form action="<?= base_url('/auth/login') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Email</label>
                        <input type="email" name="email" id="loginEmail" class="form-control" value="<?= old('email') ?>" required autofocus>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <label class="form-label fw-medium">Password</label>
                            <a href="<?= base_url('/forgot-password') ?>" class="small text-decoration-none">Lupa password?</a>
                        </div>
                        <input type="password" name="password" id="loginPassword" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-tiketin w-100 py-2 mb-3">Masuk</button>
                </form>

                <div class="text-center small mb-3">
                    Belum punya akun? <a href="<?= base_url('/register') ?>" class="fw-semibold text-decoration-none">Daftar sekarang</a>
                </div>

                <div class="border-top pt-3">
                    <div class="small text-muted fw-semibold mb-2 text-center">Akun Demo Cepat (password: <code>password123</code>)</div>
                    <div class="d-grid gap-2">
                        <div class="row g-2">
                            <div class="col-6">
                                <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="fillDemo('customer@tiketin.id')">Customer</button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="btn btn-outline-primary btn-sm w-100" onclick="fillDemo('organizer@tiketin.id')">Organizer</button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="btn btn-outline-success btn-sm w-100" onclick="fillDemo('officer@tiketin.id')">Ticket Officer</button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="btn btn-outline-dark btn-sm w-100" onclick="fillDemo('admin@tiketin.id')">Super Admin</button>
                            </div>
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
