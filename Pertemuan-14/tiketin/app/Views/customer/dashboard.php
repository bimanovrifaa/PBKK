<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Halo, <?= esc(session()->get('user_name')) ?>!</h2>
            <p class="text-muted mb-0">Kelola pesanan tiket dan e-ticket aktif Anda dari sini.</p>
        </div>
        <a href="<?= base_url('/events') ?>" class="btn btn-tiketin"><i class="bi bi-search me-1"></i> Cari Event Baru</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card p-3 bg-white">
                <div class="small text-muted">Total Pemesanan</div>
                <div class="fs-2 fw-bold text-primary"><?= (int) $totalBookings ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card p-3 bg-white">
                <div class="small text-muted">Transaksi Lunas</div>
                <div class="fs-2 fw-bold text-success"><?= (int) $paidBookings ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card p-3 bg-white">
                <div class="small text-muted">E-Ticket Aktif</div>
                <div class="fs-2 fw-bold text-info"><?= (int) $totalTickets ?></div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Pemesanan Terbaru</h5>
            <a href="<?= base_url('/customer/bookings') ?>" class="small text-decoration-none">Lihat Semua</a>
        </div>
        <?php if (empty($bookings)): ?>
            <p class="text-muted mb-0">Belum ada pemesanan. Mulai jelajahi event favoritmu sekarang!</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Booking</th>
                            <th>Acara</th>
                            <th>Tanggal Event</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($b['booking_code']) ?></td>
                                <td><?= esc($b['event_name']) ?></td>
                                <td><?= format_date_id($b['event_date']) ?></td>
                                <td class="fw-semibold"><?= format_rupiah($b['total_amount']) ?></td>
                                <td><?= status_badge($b['status']) ?></td>
                                <td class="text-end">
                                    <a href="<?= base_url('/customer/bookings/' . $b['booking_code']) ?>" class="btn btn-outline-primary btn-sm">Detail</a>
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
