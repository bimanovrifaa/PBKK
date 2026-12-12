<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h2 class="fw-bold mb-4">Profil Akun</h2>
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Ubah Data Akun</h5>
                <form action="<?= base_url('/customer/profile') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="<?= esc($user['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?= esc($user['email']) ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. HP / WhatsApp</label>
                        <input type="text" name="phone" class="form-control" value="<?= esc($user['phone']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru (opsional)</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                    </div>
                    <button type="submit" class="btn btn-tiketin w-100">Simpan Perubahan</button>
                </form>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Riwayat Aktivitas Terbaru</h5>
                <ul class="list-group list-group-flush">
                    <?php foreach ($logs as $log): ?>
                        <li class="list-group-item px-0">
                            <div class="d-flex justify-content-between">
                                <span class="fw-semibold text-primary"><?= esc($log['activity']) ?></span>
                                <span class="small text-muted"><?= esc($log['created_at']) ?></span>
                            </div>
                            <div class="small text-muted"><?= esc($log['description']) ?></div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
