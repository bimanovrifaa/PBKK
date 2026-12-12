<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1"><?= esc($title) ?></h3>
        <p class="text-muted mb-0">Ringkasan performa penjualan tiket, acara, dan kehadiran peserta.</p>
    </div>
    <a href="<?= base_url('/admin/events/create') ?>" class="btn btn-tiketin"><i class="bi bi-plus-lg me-1"></i> Buat Acara Baru</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card p-3 bg-white">
            <div class="small text-muted">Total Acara</div>
            <div class="fs-2 fw-bold text-primary"><?= (int) $stats['total_events'] ?></div>
            <div class="small text-muted">Kuota tersedia: <?= number_format($stats['tickets_available']) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3 bg-white">
            <div class="small text-muted">Tiket Terjual</div>
            <div class="fs-2 fw-bold text-success"><?= number_format($stats['tickets_sold']) ?></div>
            <div class="small text-muted">Dari total kuota <?= number_format($stats['total_quota']) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3 bg-white">
            <div class="small text-muted">Total Pendapatan (Paid)</div>
            <div class="fs-4 fw-bold text-primary mt-1"><?= format_rupiah($stats['total_revenue']) ?></div>
            <div class="small text-muted"><?= (int) $stats['paid_transactions'] ?> / <?= (int) $stats['total_transactions'] ?> transaksi lunas</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3 bg-white">
            <div class="small text-muted">Rekap Check-in</div>
            <div class="fs-2 fw-bold text-warning"><?= (int) $stats['total_checked_in'] ?> / <?= (int) $stats['total_issued'] ?></div>
            <div class="small text-muted">Peserta hadir vs tiket terbit</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card stat-card p-4 bg-white h-100">
            <h5 class="fw-bold mb-3">Grafik Pendapatan per Acara</h5>
            <canvas id="revenueChart" height="120"></canvas>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card stat-card p-4 bg-white h-100">
            <h5 class="fw-bold mb-3">Acara Populer</h5>
            <ul class="list-group list-group-flush">
                <?php foreach ($stats['popular_events'] as $pe): ?>
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold"><?= esc($pe['event_name']) ?></div>
                            <div class="small text-muted"><?= esc($pe['venue']) ?> &bull; <?= (int) $pe['paid_orders'] ?> order lunas</div>
                        </div>
                        <span class="fw-bold text-primary"><?= format_rupiah($pe['revenue']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>

<div class="card stat-card p-4 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Transaksi Pemesanan Terbaru</h5>
        <a href="<?= base_url('/admin/bookings') ?>" class="small text-decoration-none">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode Booking</th>
                    <th>Acara</th>
                    <th>Pemesan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stats['recent_bookings'] as $rb): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($rb['booking_code']) ?></td>
                        <td><?= esc($rb['event_name']) ?></td>
                        <td><?= esc($rb['customer_name']) ?></td>
                        <td class="fw-bold"><?= format_rupiah($rb['total_amount']) ?></td>
                        <td><?= status_badge($rb['status']) ?></td>
                        <td class="small text-muted"><?= esc($rb['booking_date']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const labels = <?= json_encode(array_column($stats['popular_events'], 'event_name')) ?>;
const revenues = <?= json_encode(array_map('floatval', array_column($stats['popular_events'], 'revenue'))) ?>;
new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: revenues,
            backgroundColor: ['#2E2E2E', '#B5A642', '#8C2727', '#6B8E23', '#3B5998', '#A84700'],
            borderColor: '#2E2E2E',
            borderWidth: 1.5,
            borderRadius: 4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { ticks: { font: { family: 'Courier New' }, color: '#2E2E2E' } },
            y: { beginAtZero: true, ticks: { font: { family: 'Courier New' }, color: '#2E2E2E' } }
        }
    }
});
</script>
<?= $this->endSection() ?>
