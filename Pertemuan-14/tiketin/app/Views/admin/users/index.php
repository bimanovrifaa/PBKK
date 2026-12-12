<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h3 class="fw-bold mb-4">Manajemen Pengguna & Hak Akses (RBAC)</h3>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card stat-card p-4 bg-white">
            <h5 class="fw-bold mb-3">Tambah Pengguna Baru</h5>
            <form action="<?= base_url('/admin/users') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-2">
                    <label class="form-label small fw-medium">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-medium">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-medium">No. HP</label>
                    <input type="text" name="phone" class="form-control">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-medium">Role</label>
                    <select name="role_id" class="form-select" required>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= (int) $r['id'] ?>"><?= esc($r['role_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-medium">Password</label>
                    <input type="password" name="password" class="form-control" minlength="6" required>
                </div>
                <button type="submit" class="btn btn-tiketin w-100">Simpan Pengguna</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card stat-card p-4 bg-white">
            <form action="<?= base_url('/admin/users') ?>" method="get" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama / email..." value="<?= esc($search ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <select name="role" class="form-select form-select-sm">
                        <option value="">Semua Role</option>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= esc($r['role_name']) ?>" <?= ($roleFilter === $r['role_name']) ? 'selected' : '' ?>><?= esc($r['role_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama & Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?= esc($u['name']) ?></div>
                                    <div class="small text-muted"><?= esc($u['email']) ?> &bull; <?= esc($u['phone'] ?: '-') ?></div>
                                </td>
                                <td><span class="badge bg-primary-subtle text-primary text-uppercase"><?= esc($u['role_name']) ?></span></td>
                                <td><?= status_badge($u['status']) ?></td>
                                <td class="text-end text-nowrap">
                                    <form action="<?= base_url('/admin/users/' . $u['id'] . '/toggle') ?>" method="post" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline-warning btn-sm">
                                            <?= $u['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?>
                                        </button>
                                    </form>
                                    <form action="<?= base_url('/admin/users/' . $u['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
