<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h3 class="fw-bold mb-4">Daftar E-Ticket Terbit</h3>
<div class="card stat-card p-4 bg-white">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode Tiket</th>
                    <th>Kode Booking</th>
                    <th>Acara & Kategori</th>
                    <th>Peserta</th>
                    <th>Status</th>
                    <th>Diterbitkan</th>
                    <th class="text-end">PDF</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $t): ?>
                    <tr>
                        <td class="fw-bold text-primary"><?= esc($t['ticket_code']) ?></td>
                        <td class="small"><?= esc($t['booking_code']) ?></td>
                        <td>
                            <div class="fw-semibold"><?= esc($t['event_name']) ?></div>
                            <div class="small text-muted"><?= esc($t['ticket_name']) ?></div>
                        </td>
                        <td>
                            <div><?= esc($t['attendee_name']) ?></div>
                            <div class="small text-muted"><?= esc($t['attendee_email']) ?></div>
                        </td>
                        <td><?= status_badge($t['status']) ?></td>
                        <td class="small"><?= esc($t['issued_at']) ?></td>
                        <td class="text-end">
                            <a href="<?= base_url('/customer/tickets/' . $t['ticket_code'] . '/pdf') ?>" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-file-earmark-pdf"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
