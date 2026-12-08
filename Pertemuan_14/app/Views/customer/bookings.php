<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h2 class="fw-bold mb-4">Riwayat Pemesanan</h2>
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <?php if (empty($bookings)): ?>
            <div class="text-center py-4">
                <p class="text-muted">Belum ada transaksi pemesanan.</p>
                <a href="<?= base_url('/events') ?>" class="btn btn-tiketin">Cari Event</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Booking</th>
                            <th>Acara</th>
                            <th>Tanggal Pesan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                            <tr>
                                <td class="fw-bold"><?= esc($b['booking_code']) ?></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($b['event_name']) ?></div>
                                    <div class="small text-muted"><?= esc($b['venue']) ?></div>
                                </td>
                                <td class="small"><?= esc($b['booking_date']) ?></td>
                                <td class="fw-bold text-primary"><?= format_rupiah($b['total_amount']) ?></td>
                                <td><?= status_badge($b['status']) ?></td>
                                <td class="text-end">
                                    <a href="<?= base_url('/customer/bookings/' . $b['booking_code']) ?>" class="btn btn-tiketin btn-sm">
                                        <?= $b['status'] === 'pending' ? 'Bayar Sekarang' : 'Lihat Detail' ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
