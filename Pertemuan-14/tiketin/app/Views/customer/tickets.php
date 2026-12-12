<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container container-zine py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 pb-3" style="border-bottom: 2px solid var(--grunge-black);">
        <div>
            <h1 class="h2 fw-bold mb-1"><i class="bi bi-ticket-detailed me-2"></i>Tiket Saya (E-Ticket)</h1>
            <p class="mb-0" style="color: var(--grunge-grey);">Tunjukkan QR Code di bawah atau unduh PDF untuk check-in di lokasi.</p>
        </div>
        <a href="<?= base_url('/events') ?>" class="btn btn-outline-primary btn-sm">Cari Event Lain</a>
    </div>

    <?php if (empty($tickets)): ?>
        <div class="card p-5 text-center">
            <i class="bi bi-ticket-perforated display-4" style="color: var(--grunge-grey);"></i>
            <h2 class="h5 mt-3 fw-bold">Belum ada E-Ticket</h2>
            <p class="mx-auto" style="color: var(--grunge-grey);">E-Ticket otomatis terbit segera setelah pembayaran pesanan Anda terverifikasi.</p>
            <div class="mt-2">
                <a href="<?= base_url('/events') ?>" class="btn btn-tiketin">Cari Event Sekarang</a>
            </div>
        </div>
    <?php else: ?>
        <div class="zine-grid zine-stagger">
            <?php foreach ($tickets as $idx => $t): ?>
                <article class="card h-100 zine-reveal zine-item-half <?= $idx % 2 === 0 ? 'grunge-tape' : 'grunge-tape grunge-tape-right' ?>">
                    <div class="p-3" style="background-color: var(--grunge-black); color: var(--grunge-paper); border-bottom: 2px dashed var(--grunge-yellow); border-top-left-radius: 6px; border-top-right-radius: 6px;">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <span class="stamp-tag"><?= esc($t['ticket_name']) ?></span>
                            <?= status_badge($t['status']) ?>
                        </div>
                        <h2 class="h5 fw-bold mt-2 mb-0" style="color: var(--grunge-paper);"><?= esc($t['event_name']) ?></h2>
                    </div>
                    <div class="card-body text-center p-4">
                        <div class="d-inline-block p-2 mb-2" style="background: #FAF6EE; border: 1.5px solid var(--grunge-black); border-radius: 4px;">
                            <img src="<?= $t['qr_uri'] ?>" alt="QR Code <?= esc($t['ticket_code']) ?>" style="width: 165px; height: 165px;">
                        </div>
                        <div class="fw-bold fs-5 tabular-nums"><?= esc($t['ticket_code']) ?></div>
                        <div class="small mb-3 tabular-nums" style="color: var(--grunge-grey);">Booking: <?= esc($t['booking_code']) ?></div>

                        <div class="text-start small p-3 mb-3" style="background: var(--grunge-paper-dark); border: 1.5px solid var(--grunge-black); border-radius: 4px;">
                            <div><strong>Peserta:</strong> <?= esc($t['attendee_name']) ?></div>
                            <div class="tabular-nums"><strong>Tanggal:</strong> <?= format_date_id($t['event_date']) ?> (<?= substr($t['start_time'], 0, 5) ?> WIB)</div>
                            <div><strong>Lokasi:</strong> <?= esc($t['venue']) ?></div>
                        </div>

                        <a href="<?= base_url('/customer/tickets/' . $t['ticket_code'] . '/pdf') ?>" class="btn btn-tiketin w-100">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Unduh E-Ticket (PDF)
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
