<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h3 class="fw-bold mb-4">Kategori Acara</h3>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card stat-card p-4 bg-white">
            <h5 class="fw-bold mb-3">Tambah Kategori</h5>
            <form action="<?= base_url('/admin/categories') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-2">
                    <label class="form-label small fw-medium">Nama Kategori</label>
                    <input type="text" name="category_name" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-medium">Icon (Bootstrap Icons)</label>
                    <input type="text" name="icon" class="form-control" value="bi-calendar-event">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-medium">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-tiketin w-100">Simpan Kategori</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card stat-card p-4 bg-white">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kategori</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $c): ?>
                        <tr>
                            <td class="fw-bold"><i class="bi <?= esc($c['icon']) ?> text-primary me-2"></i><?= esc($c['category_name']) ?></td>
                            <td class="small text-muted"><?= esc($c['slug']) ?></td>
                            <td class="small"><?= esc($c['description']) ?></td>
                            <td class="text-end">
                                <form action="<?= base_url('/admin/categories/' . $c['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus kategori ini?');">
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
<?= $this->endSection() ?>
