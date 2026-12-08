<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $adminFee = (float) (env('tiketin.adminFee') !== null ? env('tiketin.adminFee') : 5000); ?>
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('/events') ?>">Event</a></li>
            <li class="breadcrumb-item active"><?= esc($event['event_name']) ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <?php if (! empty($event['poster'])): ?>
                    <img src="<?= base_url($event['poster']) ?>" class="w-100 object-fit-cover" style="max-height: 360px;" alt="<?= esc($event['event_name']) ?>">
                <?php else: ?>
                    <div class="event-poster-placeholder" style="height: 280px;">
                        <span class="badge bg-warning text-dark mb-2 fs-6"><?= esc($event['category_name']) ?></span>
                        <h2 class="fw-bold text-center px-3"><?= esc($event['event_name']) ?></h2>
                    </div>
                <?php endif; ?>
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge bg-primary-subtle text-primary px-3 py-2"><?= esc($event['category_name']) ?></span>
                        <span class="badge bg-light text-dark border px-3 py-2"><i class="bi bi-person-badge me-1"></i> <?= esc($event['organizer_name']) ?></span>
                    </div>
                    <h2 class="fw-bold mb-3"><?= esc($event['event_name']) ?></h2>
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <div class="small text-muted"><i class="bi bi-calendar-event text-primary me-1"></i> Tanggal & Waktu</div>
                                <div class="fw-semibold mt-1"><?= format_date_id($event['event_date']) ?></div>
                                <div class="small text-muted"><?= substr($event['start_time'], 0, 5) ?> – <?= substr($event['end_time'], 0, 5) ?> WIB</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <div class="small text-muted"><i class="bi bi-geo-alt text-primary me-1"></i> Lokasi</div>
                                <div class="fw-semibold mt-1"><?= esc($event['venue']) ?></div>
                                <div class="small text-muted"><?= esc($event['address']) ?></div>
                            </div>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-2">Deskripsi Acara</h5>
                    <p class="text-secondary lh-lg mb-0"><?= nl2br(esc($event['description'])) ?></p>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 90px;">
                <h4 class="fw-bold mb-3"><i class="bi bi-ticket-perforated text-primary me-2"></i>Pilih Tiket</h4>

                <?php if (empty($event['tickets'])): ?>
                    <div class="alert alert-warning mb-0">Belum ada kategori tiket yang tersedia untuk acara ini.</div>
                <?php else: ?>
                    <form action="<?= base_url('/customer/bookings') ?>" method="post" id="bookingForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="event_id" value="<?= (int) $event['id'] ?>">

                        <div class="vstack gap-3 mb-4">
                            <?php foreach ($event['tickets'] as $t): ?>
                                <div class="border rounded-3 p-3 <?= $t['available'] <= 0 ? 'bg-light opacity-75' : 'bg-white' ?>">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div>
                                            <div class="fw-bold"><?= esc($t['ticket_name']) ?></div>
                                            <div class="small text-muted"><?= esc($t['description']) ?></div>
                                            <div class="fw-bold text-primary mt-1"><?= format_rupiah($t['price']) ?></div>
                                            <div class="small <?= $t['available'] > 0 ? 'text-success' : 'text-danger' ?>">
                                                <?= $t['available'] > 0 ? "Tersedia: {$t['available']} tiket (maks. {$t['max_per_order']}/order)" : 'Tiket Habis' ?>
                                            </div>
                                        </div>
                                        <div style="width: 90px;">
                                            <input type="number"
                                                   name="qty[<?= (int) $t['id'] ?>]"
                                                   class="form-control text-center qty-input"
                                                   data-price="<?= (float) $t['price'] ?>"
                                                   min="0"
                                                   max="<?= min((int) $t['max_per_order'], (int) $t['available']) ?>"
                                                   value="0"
                                                   <?= $t['available'] <= 0 ? 'disabled' : '' ?>>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <hr>
                        <h6 class="fw-bold mb-3">Data Pemesan / Peserta</h6>
                        <div class="mb-2">
                            <label class="form-label small fw-medium">Nama Lengkap</label>
                            <input type="text" name="customer_name" class="form-control form-control-sm" value="<?= esc(old('customer_name') ?: session()->get('user_name')) ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-medium">Email (untuk E-Ticket)</label>
                            <input type="email" name="customer_email" class="form-control form-control-sm" value="<?= esc(old('customer_email') ?: session()->get('user_email')) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-medium">No. HP / WhatsApp</label>
                            <input type="text" name="customer_phone" class="form-control form-control-sm" value="<?= esc(old('customer_phone') ?: session()->get('user_phone')) ?>" required>
                        </div>

                        <div class="bg-light rounded-3 p-3 mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Subtotal Tiket</span>
                                <span id="subtotalText">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Biaya Admin</span>
                                <span id="adminFeeText"><?= format_rupiah($adminFee) ?></span>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between fw-bold fs-5 text-primary">
                                <span>Total</span>
                                <span id="totalText">Rp 0</span>
                            </div>
                        </div>

                        <?php if (session()->get('isLoggedIn')): ?>
                            <button type="submit" class="btn btn-tiketin w-100 py-2 fs-6">
                                <i class="bi bi-bag-check me-1"></i> Pesan & Lanjut Pembayaran
                            </button>
                        <?php else: ?>
                            <a href="<?= base_url('/login') ?>" class="btn btn-tiketin w-100 py-2">
                                Masuk untuk Memesan Tiket
                            </a>
                        <?php endif; ?>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const adminFee = <?= json_encode($adminFee) ?>;
const inputs = document.querySelectorAll('.qty-input');
function formatRp(val) {
    return 'Rp ' + Math.round(val).toLocaleString('id-ID');
}
function recalc() {
    let subtotal = 0;
    let totalQty = 0;
    inputs.forEach(inp => {
        const qty = parseInt(inp.value || '0', 10);
        const price = parseFloat(inp.dataset.price || '0');
        if (qty > 0) {
            subtotal += qty * price;
            totalQty += qty;
        }
    });
    document.getElementById('subtotalText').textContent = formatRp(subtotal);
    const total = totalQty > 0 ? subtotal + adminFee : 0;
    document.getElementById('totalText').textContent = formatRp(total);
}
inputs.forEach(inp => inp.addEventListener('input', recalc));
recalc();
</script>
<?= $this->endSection() ?>
