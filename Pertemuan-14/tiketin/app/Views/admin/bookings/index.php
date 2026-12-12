<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h3 class="fw-bold mb-0">Data Pemesanan (Bookings)</h3>
    <div class="d-flex gap-2">
        <?php foreach (['' => 'Semua', 'pending' => 'Pending', 'paid' => 'Paid', 'expired' => 'Expired', 'cancelled' => 'Cancelled'] as $k => $lbl): ?>
            <a href="<?= base_url('/admin/bookings' . ($k ? '?status=' . $k : '')) ?>"
               class="btn btn-sm <?= ($activeStatus === $k || ($k === '' && empty($activeStatus))) ? 'btn-primary' : 'btn-outline-secondary' ?>">
                <?= $lbl ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<div class="card stat-card p-4 bg-white">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode Booking</th>
                    <th>Acara</th>
                    <th>Pemesan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th class="text-end">Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td class="fw-bold"><?= esc($b['booking_code']) ?></td>
                        <td><?= esc($b['event_name']) ?></td>
                        <td>
                            <div><?= esc($b['customer_name']) ?></div>
                            <div class="small text-muted"><?= esc($b['customer_email']) ?></div>
                        </td>
                        <td class="fw-bold text-primary"><?= format_rupiah($b['total_amount']) ?></td>
                        <td><?= status_badge($b['status']) ?></td>
                        <td class="small"><?= esc($b['booking_date']) ?></td>
                        <td class="text-end">
                            <a href="<?= base_url('/customer/bookings/' . $b['booking_code']) ?>" class="btn btn-outline-primary btn-sm">Lihat</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
