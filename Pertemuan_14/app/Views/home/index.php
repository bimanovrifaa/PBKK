<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-tiketin py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(255,255,255,0.15);">
                    <i class="bi bi-patch-check-fill text-warning me-1"></i> Platform Tiket Event Terpercaya
                </span>
                <h1 class="display-5 fw-bold lh-sm mb-3">
                    Temukan, Pesan, dan Nikmati Berbagai <span class="highlight-accent">Event Favoritmu</span>
                </h1>
                <p class="lead text-light opacity-75 mb-4">
                    Seminar & workshop, konser & pertunjukan, kegiatan pendidikan, festival & pameran, hingga kegiatan komunitas — lebih mudah, aman, dan 100% online di TIKETIN.
                </p>

                <form action="<?= base_url('/events') ?>" method="get" class="bg-white p-2 rounded-4 shadow-lg d-flex gap-2 mb-4" style="max-width: 560px;">
                    <input type="text" name="q" class="form-control border-0 shadow-none" placeholder="Cari konser, seminar, festival, atau lokasi..." value="<?= esc($search ?? '') ?>">
                    <button type="submit" class="btn btn-tiketin px-4 rounded-3 text-nowrap">
                        <i class="bi bi-search me-1"></i> Cari Event
                    </button>
                </form>

                <div class="row g-3 mt-2">
                    <div class="col-sm-4 d-flex align-items-center gap-2">
                        <i class="bi bi-lightning-charge-fill text-warning fs-4"></i>
                        <div>
                            <div class="fw-semibold small">Cepat & Mudah</div>
                            <div class="text-light opacity-75" style="font-size: 0.78rem;">Pemesanan beberapa klik</div>
                        </div>
                    </div>
                    <div class="col-sm-4 d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check text-info fs-4"></i>
                        <div>
                            <div class="fw-semibold small">Aman & Terverifikasi</div>
                            <div class="text-light opacity-75" style="font-size: 0.78rem;">Transaksi & stok atomik</div>
                        </div>
                    </div>
                    <div class="col-sm-4 d-flex align-items-center gap-2">
                        <i class="bi bi-qr-code text-success fs-4"></i>
                        <div>
                            <div class="fw-semibold small">E-Tiket (QR Code)</div>
                            <div class="text-light opacity-75" style="font-size: 0.78rem;">Digital, praktis, paperless</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 d-none d-lg-block">
                <div class="card border-0 rounded-4 shadow-lg text-dark p-4" style="background: rgba(255,255,255,0.96);">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-semibold">
                            <i class="bi bi-qr-code-scan me-1"></i> E-Ticket Instan
                        </span>
                        <span class="badge bg-success">Terverifikasi</span>
                    </div>
                    <h5 class="fw-bold mb-1">Music Fest 2026</h5>
                    <p class="text-muted small mb-3"><i class="bi bi-geo-alt me-1"></i>JIEC, Surabaya</p>
                    <div class="p-3 rounded-3 bg-light border d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="small text-muted">Kategori</div>
                            <div class="fw-bold text-primary">VIP Fast-Track</div>
                        </div>
                        <div class="text-end">
                            <div class="small text-muted">Mulai dari</div>
                            <div class="fw-bold">Rp 75.000</div>
                        </div>
                    </div>
                    <a href="<?= base_url('/events') ?>" class="btn btn-tiketin w-100 py-2">
                        Jelajahi Semua Event <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Event Populer & Filter Kategori -->
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-1">Event Populer</h2>
                <p class="text-muted mb-0">Pilih kategori dan pesan tiket resmi sebelum kehabisan.</p>
            </div>
            <a href="<?= base_url('/events') ?>" class="fw-semibold text-decoration-none">
                Lihat Semua Event <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="<?= base_url('/') ?>" class="cat-pill <?= empty($activeCategory) ? 'active' : '' ?>">
                Semua Event
            </a>
            <?php foreach ($categories as $cat): ?>
                <a href="<?= base_url('/?kategori=' . urlencode($cat['slug'])) ?>"
                   class="cat-pill <?= ($activeCategory === $cat['slug']) ? 'active' : '' ?>">
                    <i class="bi <?= esc($cat['icon'] ?: 'bi-calendar-event') ?> me-1"></i>
                    <?= esc($cat['category_name']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($events)): ?>
            <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                <i class="bi bi-calendar-x display-4 text-muted"></i>
                <h5 class="mt-3 fw-bold">Belum ada event untuk kategori ini</h5>
                <a href="<?= base_url('/events') ?>" class="btn btn-tiketin mt-2">Lihat Semua Event</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($events as $ev): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="card event-card h-100 shadow-sm">
                            <?php if (! empty($ev['poster'])): ?>
                                <img src="<?= base_url($ev['poster']) ?>" class="card-img-top object-fit-cover" style="height: 185px;" alt="<?= esc($ev['event_name']) ?>">
                            <?php else: ?>
                                <div class="event-poster-placeholder p-3 text-center">
                                    <i class="bi <?= esc($ev['category_icon'] ?? 'bi-calendar-event') ?> display-5 mb-2 opacity-75"></i>
                                    <span class="badge bg-warning text-dark"><?= esc($ev['category_name']) ?></span>
                                </div>
                            <?php endif; ?>

                            <div class="card-body d-flex flex-column">
                                <div class="small text-primary fw-semibold mb-1"><?= esc($ev['category_name']) ?></div>
                                <h5 class="card-title fw-bold mb-2"><?= esc($ev['event_name']) ?></h5>
                                <div class="small text-muted mb-1">
                                    <i class="bi bi-calendar3 me-1"></i> <?= format_date_id($ev['event_date']) ?>
                                </div>
                                <div class="small text-muted mb-3">
                                    <i class="bi bi-geo-alt me-1"></i> <?= esc($ev['venue']) ?>
                                </div>
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-muted" style="font-size: 0.72rem;">Mulai dari</div>
                                        <div class="fw-bold text-primary"><?= format_rupiah($ev['min_price']) ?></div>
                                    </div>
                                    <a href="<?= base_url('/events/' . $ev['slug']) ?>" class="btn btn-tiketin btn-sm px-3">
                                        Beli Tiket
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
