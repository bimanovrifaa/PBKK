<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $adminFee = (float) (env('tiketin.adminFee') !== null ? env('tiketin.adminFee') : 5000); ?>
<div class="container container-zine py-5">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('/events') ?>">Event</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= esc($event['event_name']) ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card grunge-tape mb-4">
                <div class="event-poster-wrap">
                    <?php if (! empty($event['poster'])): ?>
                        <img src="<?= base_url($event['poster']) ?>" class="w-100 object-fit-cover" style="max-height: 360px; filter: contrast(1.06) saturate(0.85);" alt="<?= esc($event['event_name']) ?>">
                    <?php else: ?>
                        <div class="event-poster-placeholder" style="min-height: 250px;">
                            <span class="stamp-tag mb-2"><?= esc($event['category_name']) ?></span>
                            <h1 class="h2 fw-bold mb-0" style="color: var(--grunge-paper);"><?= esc($event['event_name']) ?></h1>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="stamp-tag"><?= esc($event['category_name']) ?></span>
                        <span class="stamp-tag stamp-tag-dark"><i class="bi bi-person-badge me-1"></i> <?= esc($event['organizer_name']) ?></span>
                    </div>
                    <?php if (! empty($event['poster'])): ?>
                        <h1 class="h2 fw-bold mb-3"><?= esc($event['event_name']) ?></h1>
                    <?php endif; ?>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="p-3 h-100" style="background: var(--grunge-paper-dark); border: 1.5px solid var(--grunge-black); border-radius: 4px;">
                                <div class="small fw-bold" style="color: var(--grunge-grey);"><i class="bi bi-calendar-event me-1"></i> Tanggal &amp; Waktu</div>
                                <div class="fw-bold mt-1 tabular-nums"><?= format_date_id($event['event_date']) ?></div>
                                <div class="small tabular-nums" style="color: var(--grunge-grey);"><?= substr($event['start_time'], 0, 5) ?> – <?= substr($event['end_time'], 0, 5) ?> WIB</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 h-100" style="background: var(--grunge-paper-dark); border: 1.5px solid var(--grunge-black); border-radius: 4px;">
                                <div class="small fw-bold" style="color: var(--grunge-grey);"><i class="bi bi-geo-alt-fill me-1" style="color: var(--grunge-red);"></i> Lokasi</div>
                                <div class="fw-bold mt-1"><?= esc($event['venue']) ?></div>
                                <div class="small" style="color: var(--grunge-grey);"><?= esc($event['address']) ?></div>
                            </div>
                        </div>
                    </div>

                    <h2 class="h5 fw-bold mb-2">Deskripsi Acara</h2>
                    <p class="mb-0" style="color: var(--grunge-black);"><?= nl2br(esc($event['description'])) ?></p>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card grunge-tape grunge-tape-right p-4 sticky-top" style="top: 90px;">
                <h2 class="h4 fw-bold mb-3 pb-2" style="border-bottom: 2px dashed var(--grunge-black);">
                    <i class="bi bi-ticket-perforated me-2"></i>Pilih Tiket
                </h2>

                <?php if (empty($event['tickets'])): ?>
                    <div class="alert alert-warning mb-0">Belum ada kategori tiket yang tersedia untuk acara ini.</div>
                <?php else: ?>
                    <form action="<?= base_url('/customer/bookings') ?>" method="post" id="bookingForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="event_id" value="<?= (int) $event['id'] ?>">

                        <div class="vstack gap-3 mb-4">
                            <?php foreach ($event['tickets'] as $t): ?>
                                <div class="p-3" style="border: 1.5px solid var(--grunge-black); border-radius: 4px; background: <?= $t['available'] <= 0 ? 'var(--grunge-paper-dark)' : '#FAF6EE' ?>; opacity: <?= $t['available'] <= 0 ? '0.7' : '1' ?>;">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div>
                                            <div class="fw-bold"><?= esc($t['ticket_name']) ?></div>
                                            <div class="small" style="color: var(--grunge-grey);"><?= esc($t['description']) ?></div>
                                            <div class="fw-bold fs-5 mt-1 price-figure"><?= format_rupiah($t['price']) ?></div>
                                            <div class="small fw-bold tabular-nums <?= $t['available'] > 0 ? 'text-success' : 'text-danger' ?>">
                                                <?= $t['available'] > 0 ? "Tersedia: {$t['available']} tiket (maks. {$t['max_per_order']}/order)" : 'Tiket Habis' ?>
                                            </div>
                                        </div>
                                        <div style="width: 86px;">
                                            <label for="qty_<?= (int) $t['id'] ?>" class="visually-hidden">Jumlah <?= esc($t['ticket_name']) ?></label>
                                            <input id="qty_<?= (int) $t['id'] ?>"
                                                   type="number"
                                                   name="qty[<?= (int) $t['id'] ?>]"
                                                   class="form-control text-center qty-input tabular-nums"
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

                        <hr style="border-top: 1.5px dashed var(--grunge-black);">
                        <h3 class="h6 fw-bold mb-3">Data Pemesan / Peserta</h3>
                        <div class="mb-2">
                            <label for="customer_name" class="form-label">Nama Lengkap</label>
                            <input id="customer_name" type="text" name="customer_name" class="form-control form-control-sm" autocomplete="name" value="<?= esc(old('customer_name') ?: session()->get('user_name')) ?>" required>
                        </div>
                        <div class="mb-2">
                            <label for="customer_email" class="form-label">Email (untuk E-Ticket)</label>
                            <input id="customer_email" type="email" name="customer_email" class="form-control form-control-sm" autocomplete="email" value="<?= esc(old('customer_email') ?: session()->get('user_email')) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="customer_phone" class="form-label">No. HP / WhatsApp</label>
                            <input id="customer_phone" type="text" name="customer_phone" class="form-control form-control-sm" autocomplete="tel" value="<?= esc(old('customer_phone') ?: session()->get('user_phone')) ?>" required>
                        </div>

                        <div class="p-3 mb-3" style="background: var(--grunge-paper-dark); border: 1.5px solid var(--grunge-black); border-radius: 4px;">
                            <div class="d-flex justify-content-between small mb-1 tabular-nums">
                                <span>Subtotal Tiket</span>
                                <span id="subtotalText">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between small mb-1 tabular-nums">
                                <span>Biaya Admin</span>
                                <span id="adminFeeText"><?= format_rupiah($adminFee) ?></span>
                            </div>
                            <hr class="my-2" style="border-top: 1.5px dashed var(--grunge-black);">
                            <div class="d-flex justify-content-between fw-bold fs-5 tabular-nums">
                                <span>Total</span>
                                <span id="totalText">Rp 0</span>
                            </div>
                        </div>

                        <?php if (session()->get('isLoggedIn')): ?>
                            <button type="submit" class="btn btn-grunge-orange w-100 py-2 fs-6">
                                <i class="bi bi-bag-check me-1"></i> Pesan &amp; Lanjut Pembayaran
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
