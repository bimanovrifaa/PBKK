<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container container-zine py-5">
    <div class="mb-5 pb-3" style="border-bottom: 2px solid var(--grunge-black);">
        <span class="stamp-tag mb-2">PANDUAN RESMI</span>
        <h1 class="h2 fw-bold mb-1">Alur Pemesanan &amp; Validasi Tiket</h1>
        <p class="mb-0" style="color: var(--grunge-grey);">Enam langkah dari pencarian acara hingga check-in QR Code di lokasi.</p>
    </div>

    <?php
    $steps = [
        ['01', 'bi-search', 'Cari Event', 'Jelajahi dan cari acara berdasarkan kategori atau lokasi.', 'zine-item-featured'],
        ['02', 'bi-ticket-perforated', 'Pilih Tiket', 'Pilih kategori tiket (Early Bird, Regular, VIP) dan jumlah pembelian.', 'zine-item-side'],
        ['03', 'bi-person-vcard', 'Checkout', 'Isi data pemesan dan konfirmasi rincian tagihan.', 'zine-item-half'],
        ['04', 'bi-credit-card', 'Pembayaran', 'Bayar melalui Virtual Account, QRIS, E-Wallet, atau Transfer Bank.', 'zine-item-half'],
        ['05', 'bi-patch-check', 'Verifikasi', 'Sistem memverifikasi pembayaran secara otomatis & real-time.', 'zine-item-side'],
        ['06', 'bi-qr-code', 'Terima E-Ticket', 'E-Ticket ber-QR Code langsung terbit dan dapat diunduh dalam PDF.', 'zine-item-featured'],
    ];
    ?>
    <div class="zine-grid zine-stagger mb-5">
        <?php foreach ($steps as $idx => $s): ?>
            <article class="card p-4 zine-reveal <?= $s[4] ?> <?= $idx % 3 === 0 ? 'grunge-tape' : '' ?>">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="stamp-tag stamp-tag-dark tabular-nums">STEP <?= $s[0] ?></span>
                    <i class="bi <?= $s[1] ?> fs-3" style="color: var(--grunge-red);"></i>
                </div>
                <h2 class="h5 fw-bold mb-2"><?= $s[2] ?></h2>
                <p class="small mb-0" style="color: var(--grunge-grey);"><?= $s[3] ?></p>
            </article>
        <?php endforeach; ?>
    </div>

    <div>
        <a href="<?= base_url('/events') ?>" class="btn btn-grunge-orange btn-lg px-4">Mulai Cari Event Sekarang <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
</div>
<?= $this->endSection() ?>
