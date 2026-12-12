<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <a href="<?= base_url('/customer/bookings') ?>" class="text-decoration-none small">&larr; Kembali ke Riwayat Pemesanan</a>
            <h2 class="fw-bold mt-1 mb-0">Booking <?= esc($booking['booking_code']) ?></h2>
        </div>
        <div><?= status_badge($booking['status']) ?></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-3">Ringkasan Acara & Tiket</h5>
                <div class="p-3 bg-light rounded-3 mb-3">
                    <div class="fw-bold fs-5"><?= esc($booking['event_name']) ?></div>
                    <div class="small text-muted"><i class="bi bi-calendar3 me-1"></i> <?= format_date_id($booking['event_date']) ?> &bull; <?= substr($booking['start_time'], 0, 5) ?> WIB</div>
                    <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i> <?= esc($booking['venue']) ?> – <?= esc($booking['address']) ?></div>
                </div>

                <table class="table table-sm mb-3">
                    <thead>
                        <tr class="text-muted">
                            <th>Kategori Tiket</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($booking['items'] as $item): ?>
                            <tr>
                                <td class="fw-medium"><?= esc($item['ticket_name']) ?></td>
                                <td class="text-center"><?= (int) $item['quantity'] ?></td>
                                <td class="text-end"><?= format_rupiah($item['unit_price']) ?></td>
                                <td class="text-end fw-semibold"><?= format_rupiah($item['subtotal']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="border-top pt-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Subtotal</span>
                        <span><?= format_rupiah($booking['subtotal']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Biaya Admin</span>
                        <span><?= format_rupiah($booking['admin_fee']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold fs-5 text-primary mt-2">
                        <span>Total Pembayaran</span>
                        <span><?= format_rupiah($booking['total_amount']) ?></span>
                    </div>
                </div>
            </div>

            <?php if ($booking['status'] === 'paid' && ! empty($booking['tickets'])): ?>
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-3 text-success"><i class="bi bi-qr-code me-2"></i>E-Ticket Anda Siap Digunakan</h5>
                    <div class="row g-3">
                        <?php foreach ($booking['tickets'] as $t): ?>
                            <div class="col-md-6">
                                <div class="border rounded-4 p-3 text-center h-100">
                                    <div class="small text-muted"><?= esc($t['ticket_name']) ?></div>
                                    <div class="fw-bold text-primary mb-2"><?= esc($t['ticket_code']) ?></div>
                                    <img src="<?= $t['qr_uri'] ?>" alt="QR Code" style="width: 150px; height: 150px;" class="mb-2">
                                    <div class="small fw-semibold"><?= esc($t['attendee_name']) ?></div>
                                    <div class="my-2"><?= status_badge($t['status']) ?></div>
                                    <a href="<?= base_url('/customer/tickets/' . $t['ticket_code'] . '/pdf') ?>" class="btn btn-outline-primary btn-sm w-100">
                                        <i class="bi bi-file-earmark-pdf me-1"></i> Unduh PDF
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-credit-card text-primary me-2"></i>Pembayaran</h5>

                <?php if ($booking['status'] === 'pending'): ?>
                    <div class="alert alert-warning small">
                        <i class="bi bi-clock-history me-1"></i>
                        Batas waktu pembayaran: <strong><?= esc($booking['expired_at']) ?></strong>
                    </div>

                    <?php
                    $latestPendingPayment = null;
                    foreach ($booking['payments'] as $p) {
                        if ($p['payment_status'] === 'pending') {
                            $latestPendingPayment = $p;
                            break;
                        }
                    }
                    ?>

                    <?php if ($latestPendingPayment): ?>
                        <div class="p-3 border rounded-3 bg-light mb-3">
                            <div class="small text-muted">Referensi Pembayaran</div>
                            <div class="fw-bold"><?= esc($latestPendingPayment['payment_reference']) ?></div>
                            <div class="small text-muted mt-2">Metode</div>
                            <div class="fw-semibold text-uppercase"><?= esc(str_replace('_', ' ', $latestPendingPayment['payment_method'])) ?></div>
                            <div class="small text-muted mt-2">Nomor VA / Kode Bayar</div>
                            <div class="fs-5 fw-bold text-primary"><?= esc($latestPendingPayment['payment_account']) ?></div>
                            <div class="small text-muted mt-2">Nominal</div>
                            <div class="fw-bold"><?= format_rupiah($latestPendingPayment['amount']) ?></div>
                        </div>

                        <form action="<?= base_url('/customer/payments/' . $latestPendingPayment['payment_reference'] . '/simulate') ?>" method="post" class="mb-2">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                                <i class="bi bi-check2-circle me-1"></i> Simulasikan Pembayaran Berhasil (Sandbox)
                            </button>
                        </form>
                    <?php else: ?>
                        <form action="<?= base_url('/customer/payments') ?>" method="post" class="mb-3">
                            <?= csrf_field() ?>
                            <input type="hidden" name="booking_code" value="<?= esc($booking['booking_code']) ?>">
                            <div class="mb-3">
                                <label class="form-label fw-medium">Pilih Metode Pembayaran</label>
                                <?php foreach ($paymentMethods as $key => $label): ?>
                                    <div class="form-check border rounded-3 p-2 ps-5 mb-2">
                                        <input class="form-check-input" type="radio" name="payment_method" id="pm_<?= $key ?>" value="<?= $key ?>" <?= $key === 'qris' ? 'checked' : '' ?>>
                                        <label class="form-check-label fw-medium" for="pm_<?= $key ?>"><?= esc($label) ?></label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button type="submit" class="btn btn-tiketin w-100 py-2">Buat Instruksi Pembayaran</button>
                        </form>
                    <?php endif; ?>

                    <form action="<?= base_url('/customer/bookings/' . $booking['booking_code'] . '/cancel') ?>" method="post" onsubmit="return confirm('Batalkan pesanan ini?');">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">Batalkan Pesanan</button>
                    </form>
                <?php elseif ($booking['status'] === 'paid'): ?>
                    <div class="alert alert-success mb-0">
                        <i class="bi bi-patch-check-fill me-2"></i>
                        Pembayaran telah diverifikasi. E-Ticket Anda sudah terbit dan siap ditunjukkan saat check-in!
                    </div>
                <?php else: ?>
                    <div class="alert alert-secondary mb-0">
                        Pesanan ini berstatus <strong><?= strtoupper(esc($booking['status'])) ?></strong>.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
