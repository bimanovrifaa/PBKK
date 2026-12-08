<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="mb-4">
    <a href="<?= base_url('/admin/events') ?>" class="text-decoration-none small">&larr; Kembali ke Kelola Acara</a>
    <h3 class="fw-bold mt-1">Kategori Tiket: <?= esc($event['event_name']) ?></h3>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card stat-card p-4 bg-white">
            <h5 class="fw-bold mb-3">Tambah Kategori Tiket</h5>
            <form action="<?= base_url('/admin/events/' . $event['id'] . '/tickets') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-2">
                    <label class="form-label small fw-medium">Nama Tiket (Early Bird / Regular / VIP)</label>
                    <input type="text" name="ticket_name" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-medium">Deskripsi Singkat</label>
                    <input type="text" name="description" class="form-control">
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-medium">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" min="0" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-medium">Kuota</label>
                        <input type="number" name="quota" class="form-control" min="1" required>
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-medium">Maks / Order</label>
                        <input type="number" name="max_per_order" class="form-control" value="5" min="1" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-medium">Status</label>
                        <select name="status" class="form-select">
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-medium">Mulai Penjualan</label>
                    <input type="datetime-local" name="sale_start" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-medium">Akhir Penjualan</label>
                    <input type="datetime-local" name="sale_end" class="form-control">
                </div>
                <button type="submit" class="btn btn-tiketin w-100">Simpan Kategori Tiket</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card stat-card p-4 bg-white">
            <h5 class="fw-bold mb-3">Daftar Kategori Tiket</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Kuota</th>
                            <th>Reservasi</th>
                            <th>Terjual</th>
                            <th>Tersedia</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tickets as $t): ?>
                            <?php $avail = max(0, (int) $t['quota'] - (int) $t['reserved_qty'] - (int) $t['sold_qty']); ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?= esc($t['ticket_name']) ?></div>
                                    <div class="small text-muted">Maks <?= (int) $t['max_per_order'] ?>/order</div>
                                </td>
                                <td class="fw-semibold"><?= format_rupiah($t['price']) ?></td>
                                <td><?= (int) $t['quota'] ?></td>
                                <td><span class="badge bg-warning text-dark"><?= (int) $t['reserved_qty'] ?></span></td>
                                <td><span class="badge bg-success"><?= (int) $t['sold_qty'] ?></span></td>
                                <td class="fw-bold text-primary"><?= $avail ?></td>
                                <td><?= status_badge($t['status']) ?></td>
                                <td class="text-end">
                                    <form action="<?= base_url('/admin/events/' . $event['id'] . '/tickets/' . $t['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus kategori tiket ini?');">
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
