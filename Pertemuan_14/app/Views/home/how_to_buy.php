<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <div class="text-center mb-5">
        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-2">Panduan Pengguna</span>
        <h1 class="fw-bold">Alur Pemesanan & Validasi Tiket di TIKETIN</h1>
        <p class="text-muted">Proses 100% digital mulai dari pencarian acara hingga check-in QR Code di lokasi.</p>
    </div>

    <div class="row g-4 mb-5">
        <?php
        $steps = [
            ['1', 'bi-search', 'Cari Event', 'Jelajahi dan cari acara berdasarkan kategori atau lokasi.'],
            ['2', 'bi-ticket-perforated', 'Pilih Tiket', 'Pilih kategori tiket (Early Bird, Regular, VIP) dan jumlah pembelian.'],
            ['3', 'bi-person-vcard', 'Checkout', 'Isi data pemesan dan konfirmasi rincian tagihan.'],
            ['4', 'bi-credit-card', 'Pembayaran', 'Bayar melalui Virtual Account, QRIS, E-Wallet, atau Transfer Bank.'],
            ['5', 'bi-patch-check', 'Verifikasi', 'Sistem memverifikasi pembayaran secara otomatis & real-time.'],
            ['6', 'bi-qr-code', 'Terima E-Ticket', 'E-Ticket ber-QR Code langsung terbit dan dapat diunduh dalam PDF.'],
        ];
        foreach ($steps as $s): ?>
            <div class="col-md-4 col-lg-2">
                <div class="card border-0 shadow-sm rounded-4 h-100 text-center p-3">
                    <div class="mx-auto mb-3 rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 48px; height: 48px;">
                        <?= $s[0] ?>
                    </div>
                    <i class="bi <?= $s[1] ?> fs-2 text-primary mb-2"></i>
                    <h6 class="fw-bold"><?= $s[2] ?></h6>
                    <p class="small text-muted mb-0"><?= $s[3] ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center">
        <a href="<?= base_url('/events') ?>" class="btn btn-tiketin btn-lg px-5">Mulai Cari Event Sekarang</a>
    </div>
</div>
<?= $this->endSection() ?>
