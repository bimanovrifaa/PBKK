<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h3 class="fw-bold mb-4">Pengaturan Aplikasi & Audit Log</h3>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card stat-card p-3 bg-white">
            <div class="small text-muted">Batas Waktu Pembayaran Booking</div>
            <div class="fs-4 fw-bold text-primary"><?= esc($expiryMinutes) ?> Menit</div>
            <div class="small text-muted">Konfigurasi di <code>.env</code> (<code>tiketin.bookingExpiryMinutes</code>)</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-3 bg-white">
            <div class="small text-muted">Biaya Admin Default</div>
            <div class="fs-4 fw-bold text-primary"><?= format_rupiah($adminFee) ?></div>
            <div class="small text-muted">Konfigurasi di <code>.env</code> (<code>tiketin.adminFee</code>)</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-3 bg-white">
            <div class="small text-muted">Webhook Payment Gateway</div>
            <div class="fs-6 fw-bold text-success mt-1"><code>POST /webhooks/payment</code></div>
            <div class="small text-muted">Header: <code>X-Tiketin-Signature</code> (HMAC-SHA256)</div>
        </div>
    </div>
</div>

<div class="card stat-card p-4 bg-white">
    <h5 class="fw-bold mb-3">Audit Log Aktivitas Sistem (40 Terbaru)</h5>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                    <th>Aktivitas</th>
                    <th>Deskripsi</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $l): ?>
                    <tr>
                        <td class="small text-nowrap"><?= esc($l['created_at']) ?></td>
                        <td class="small"><?= esc($l['user_name'] ?: 'System') ?></td>
                        <td><span class="badge bg-light text-dark border"><?= esc($l['activity']) ?></span></td>
                        <td class="small"><?= esc($l['description']) ?></td>
                        <td class="small text-muted"><?= esc($l['ip_address']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
