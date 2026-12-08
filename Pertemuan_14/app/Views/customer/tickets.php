<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="bi bi-ticket-detailed text-primary me-2"></i>Tiket Saya (E-Ticket)</h2>
    <?php if (empty($tickets)): ?>
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <i class="bi bi-ticket-perforated display-4 text-muted"></i>
            <h5 class="mt-3 fw-bold">Belum ada E-Ticket</h5>
            <p class="text-muted">E-Ticket otomatis terbit segera setelah pembayaran pesanan Anda terverifikasi.</p>
            <a href="<?= base_url('/events') ?>" class="btn btn-tiketin">Cari Event Sekarang</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($tickets as $t): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                        <div class="p-3 text-white" style="background: linear-gradient(135deg, #123B72, #2563EB);">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-warning text-dark"><?= esc($t['ticket_name']) ?></span>
                                <?= status_badge($t['status']) ?>
                            </div>
                            <h5 class="fw-bold mt-2 mb-0"><?= esc($t['event_name']) ?></h5>
                        </div>
                        <div class="card-body text-center">
                            <img src="<?= $t['qr_uri'] ?>" alt="QR Code" style="width: 170px; height: 170px;" class="my-2">
                            <div class="fw-bold text-primary"><?= esc($t['ticket_code']) ?></div>
                            <div class="small text-muted mb-3">Booking: <?= esc($t['booking_code']) ?></div>
                            <div class="text-start small bg-light rounded-3 p-3 mb-3">
                                <div><strong>Peserta:</strong> <?= esc($t['attendee_name']) ?></div>
                                <div><strong>Tanggal:</strong> <?= format_date_id($t['event_date']) ?> (<?= substr($t['start_time'], 0, 5) ?> WIB)</div>
                                <div><strong>Lokasi:</strong> <?= esc($t['venue']) ?></div>
                            </div>
                            <a href="<?= base_url('/customer/tickets/' . $t['ticket_code'] . '/pdf') ?>" class="btn btn-tiketin w-100">
                                <i class="bi bi-file-earmark-pdf me-1"></i> Unduh E-Ticket (PDF)
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
