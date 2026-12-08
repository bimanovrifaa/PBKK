<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Kelola Acara</h3>
    <a href="<?= base_url('/admin/events/create') ?>" class="btn btn-tiketin"><i class="bi bi-plus-lg me-1"></i> Tambah Acara</a>
</div>

<div class="card stat-card p-4 bg-white">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Acara</th>
                    <th>Kategori</th>
                    <th>Jadwal</th>
                    <th>Kuota / Terjual</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $ev): ?>
                    <tr>
                        <td>
                            <div class="fw-bold"><?= esc($ev['event_name']) ?></div>
                            <div class="small text-muted"><?= esc($ev['venue']) ?> &bull; Org: <?= esc($ev['organizer_name']) ?></div>
                        </td>
                        <td><span class="badge bg-light text-dark border"><?= esc($ev['category_name']) ?></span></td>
                        <td class="small"><?= format_date_id($ev['event_date']) ?><br><?= substr($ev['start_time'], 0, 5) ?> - <?= substr($ev['end_time'], 0, 5) ?></td>
                        <td class="small">
                            <strong><?= (int) $ev['total_sold'] ?></strong> / <?= (int) $ev['total_quota'] ?>
                            <div class="text-muted">Sisa: <?= (int) $ev['total_available'] ?></div>
                        </td>
                        <td><?= status_badge($ev['status']) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= base_url('/admin/events/' . $ev['id'] . '/tickets') ?>" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-ticket-perforated"></i> Tiket
                            </a>
                            <a href="<?= base_url('/admin/events/' . $ev['id'] . '/edit') ?>" class="btn btn-outline-secondary btn-sm">Edit</a>
                            <form action="<?= base_url('/admin/events/' . $ev['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus acara ini?');">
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
<?= $this->endSection() ?>
