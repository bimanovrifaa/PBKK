<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="fw-bold mb-1">Laporan & Analitik</h3>
        <p class="text-muted mb-0">Ekspor laporan penjualan, acara, pembayaran, kategori tiket, dan kehadiran dalam PDF / Excel.</p>
    </div>
    <div class="d-flex gap-2">
        <?php $qs = http_build_query(['type' => $type, 'from' => $dateFrom, 'to' => $dateTo]); ?>
        <a href="<?= base_url('/admin/reports/export/pdf?' . $qs) ?>" class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
        </a>
        <a href="<?= base_url('/admin/reports/export/excel?' . $qs) ?>" class="btn btn-success">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel (.xlsx)
        </a>
    </div>
</div>

<div class="card stat-card p-4 bg-white mb-4">
    <form action="<?= base_url('/admin/reports') ?>" method="get" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-medium">Jenis Laporan</label>
            <select name="type" class="form-select">
                <option value="sales" <?= $type === 'sales' ? 'selected' : '' ?>>Penjualan Tiket & Pendapatan</option>
                <option value="events" <?= $type === 'events' ? 'selected' : '' ?>>Daftar Acara</option>
                <option value="payments" <?= $type === 'payments' ? 'selected' : '' ?>>Transaksi Pembayaran</option>
                <option value="categories" <?= $type === 'categories' ? 'selected' : '' ?>>Penjualan per Kategori Tiket</option>
                <option value="attendees" <?= $type === 'attendees' ? 'selected' : '' ?>>Daftar Peserta & Kehadiran</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-medium">Dari Tanggal</label>
            <input type="date" name="from" class="form-control" value="<?= esc($dateFrom ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-medium">Sampai Tanggal</label>
            <input type="date" name="to" class="form-control" value="<?= esc($dateTo ?? '') ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-tiketin w-100">Tampilkan</button>
        </div>
    </form>
</div>

<div class="card stat-card p-4 bg-white">
    <h5 class="fw-bold mb-3"><?= esc($report['title']) ?> (<?= count($report['rows']) ?> baris)</h5>
    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle">
            <thead class="table-light">
                <tr>
                    <?php foreach ($report['headers'] as $h): ?>
                        <th><?= esc($h) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($report['rows'])): ?>
                    <tr><td colspan="<?= count($report['headers']) ?>" class="text-center text-muted py-4">Tidak ada data untuk filter ini.</td></tr>
                <?php else: ?>
                    <?php foreach ($report['rows'] as $row): ?>
                        <tr>
                            <?php foreach ($row as $val): ?>
                                <td class="small"><?= esc((string) ($val ?? '-')) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
