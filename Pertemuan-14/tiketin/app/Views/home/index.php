<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Asymmetric 90s Grunge Gig Flyer Hero -->
<section class="hero-tiketin torn-divider-bottom">
    <div class="container container-zine">
        <div class="row align-items-center gy-4 gx-lg-5">
            <div class="col-lg-7 zine-reveal">
                <div class="mb-3">
                    <span class="stamp-tag">ZINE EDITION // TIKET RESMI ONLINE</span>
                </div>
                <h1 class="mb-3">
                    Cari acara, kunci kuota, bawa <span class="highlight-stamp">e-ticket QR</span> langsung dari layar.
                </h1>
                <p class="hero-sub mb-4">
                    Konser, seminar, workshop, pameran, hingga kegiatan komunitas — stok direservasi atomik, pembayaran terverifikasi, tanpa antre loket fisik.
                </p>

                <form action="<?= base_url('/events') ?>" method="get" class="d-flex flex-column flex-sm-row gap-2 mb-4" style="max-width: 580px;">
                    <label for="heroSearch" class="visually-hidden">Cari acara</label>
                    <input id="heroSearch" type="text" name="q" class="form-control flex-grow-1" placeholder="Ketik nama acara, konser, atau kota..." value="<?= esc($search ?? '') ?>">
                    <button type="submit" class="btn btn-grunge-orange text-nowrap px-4">
                        <i class="bi bi-search me-1"></i> Cari Event
                    </button>
                </form>

                <div class="d-flex flex-wrap gap-4 pt-2" style="border-top: 1px dashed rgba(233,225,212,0.3);">
                    <div class="d-flex align-items-center gap-2 small">
                        <i class="bi bi-shield-lock-fill" style="color: var(--grunge-yellow);"></i>
                        <span>Stok anti-overselling</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 small">
                        <i class="bi bi-qr-code-scan" style="color: var(--grunge-olive);"></i>
                        <span>QR Code unik 64-hex</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 small">
                        <i class="bi bi-file-earmark-pdf-fill" style="color: #E5A073;"></i>
                        <span>Unduh PDF instan</span>
                    </div>
                </div>
            </div>

            <!-- Asymmetric Pinned Flyer Ticket Card -->
            <div class="col-lg-5 zine-reveal">
                <?php $spotlight = $events[0] ?? null; ?>
                <div class="flyer-card grunge-tape grunge-tape-right p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom: 1.5px dashed var(--grunge-black);">
                        <span class="stamp-tag-red stamp-tag">HEADLINER</span>
                        <span class="small fw-bold tabular-nums">
                            <?= $spotlight ? format_date_id($spotlight['event_date']) : 'SEGERA' ?>
                        </span>
                    </div>
                    <?php if ($spotlight): ?>
                        <h2 class="h4 fw-bold mb-2"><?= esc($spotlight['event_name']) ?></h2>
                        <div class="small mb-3" style="color: var(--grunge-grey);">
                            <i class="bi bi-geo-alt-fill me-1" style="color: var(--grunge-red);"></i><?= esc($spotlight['venue']) ?>
                        </div>
                        <div class="p-3 mb-3 d-flex justify-content-between align-items-center" style="background: var(--grunge-paper-dark); border: 1.5px solid var(--grunge-black); border-radius: 4px;">
                            <div>
                                <div class="small" style="color: var(--grunge-grey);">Mulai dari</div>
                                <div class="fw-bold fs-5 price-figure"><?= format_rupiah($spotlight['min_price']) ?></div>
                            </div>
                            <div class="text-end">
                                <div class="small" style="color: var(--grunge-grey);">Sisa kuota</div>
                                <div class="fw-bold tabular-nums" style="color: var(--grunge-olive);"><?= (int) $spotlight['total_available'] ?> tiket</div>
                            </div>
                        </div>
                        <a href="<?= base_url('/events/' . $spotlight['slug']) ?>" class="btn btn-tiketin w-100">
                            Pesan Tiket Sekarang <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    <?php else: ?>
                        <h2 class="h4 fw-bold mb-2">Jadwal Acara Segera Hadir</h2>
                        <p class="small mb-3">Belum ada acara dipublikasikan saat ini.</p>
                        <a href="<?= base_url('/events') ?>" class="btn btn-tiketin w-100">Lihat Katalog</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Asymmetric Zine Event Listing -->
<section style="padding-block: clamp(3.5rem, 6vw, 5.5rem);">
    <div class="container container-zine">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-1">Lineup Acara Terbaru</h2>
                <p class="mb-0" style="color: var(--grunge-grey);">Filter berdasarkan kategori atau buka katalog lengkap.</p>
            </div>
            <a href="<?= base_url('/events') ?>" class="btn btn-outline-primary btn-sm">
                Semua Event <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <!-- Unified Page-Level Category Filter Bar -->
        <div class="d-flex flex-wrap gap-2 mb-4" role="navigation" aria-label="Filter kategori acara">
            <a href="<?= base_url('/') ?>" class="cat-pill <?= empty($activeCategory) ? 'active' : '' ?>">
                Semua
            </a>
            <?php foreach ($categories as $cat): ?>
                <a href="<?= base_url('/?kategori=' . urlencode($cat['slug'])) ?>"
                   class="cat-pill <?= ($activeCategory === $cat['slug']) ? 'active' : '' ?>">
                    <i class="bi <?= esc($cat['icon'] ?: 'bi-calendar-event') ?>"></i>
                    <span><?= esc($cat['category_name']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($events)): ?>
            <div class="card p-5 text-center">
                <i class="bi bi-calendar-x display-5 mb-2" style="color: var(--grunge-grey);"></i>
                <h3 class="h5 fw-bold">Belum ada event pada kategori ini</h3>
                <div class="mt-3">
                    <a href="<?= base_url('/events') ?>" class="btn btn-tiketin">Lihat Semua Event</a>
                </div>
            </div>
        <?php else: ?>
            <?php
            $tones = ['', 'tone-red', 'tone-olive', 'tone-denim', 'tone-orange'];
            $spans = ['zine-item-featured', 'zine-item-side', 'zine-item-half', 'zine-item-half', 'zine-item-wide', 'zine-item-narrow'];
            ?>
            <div class="zine-grid zine-stagger">
                <?php foreach ($events as $idx => $ev): ?>
                    <?php
                    $spanClass = $spans[$idx % count($spans)];
                    $toneClass = $tones[$idx % count($tones)];
                    $tapeClass = ($idx % 2 === 0) ? 'grunge-tape' : 'grunge-tape grunge-tape-right';
                    ?>
                    <article class="card event-card h-100 d-flex flex-column zine-reveal <?= $spanClass ?> <?= $tapeClass ?>">
                        <div class="event-poster-wrap">
                            <?php if (! empty($ev['poster'])): ?>
                                <img src="<?= base_url($ev['poster']) ?>" class="w-100 object-fit-cover" style="height: <?= $idx === 0 ? '230px' : '185px' ?>; filter: contrast(1.06) saturate(0.85);" alt="<?= esc($ev['event_name']) ?>">
                            <?php else: ?>
                                <div class="event-poster-placeholder <?= $toneClass ?>" style="min-height: <?= $idx === 0 ? '220px' : '175px' ?>;">
                                    <span class="stamp-tag mb-2"><?= esc($ev['category_name']) ?></span>
                                    <h3 class="h4 fw-bold mb-0" style="color: var(--grunge-paper);"><?= esc($ev['event_name']) ?></h3>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="card-body d-flex flex-column p-3 p-md-4">
                            <?php if (! empty($ev['poster'])): ?>
                                <div class="mb-2"><span class="stamp-tag"><?= esc($ev['category_name']) ?></span></div>
                                <h3 class="h5 fw-bold mb-2"><?= esc($ev['event_name']) ?></h3>
                            <?php endif; ?>

                            <div class="small mb-1 tabular-nums" style="color: var(--grunge-black);">
                                <i class="bi bi-calendar3 me-1"></i> <?= format_date_id($ev['event_date']) ?> &bull; <?= substr($ev['start_time'], 0, 5) ?> WIB
                            </div>
                            <div class="small mb-3" style="color: var(--grunge-grey);">
                                <i class="bi bi-geo-alt-fill me-1" style="color: var(--grunge-red);"></i> <?= esc($ev['venue']) ?>
                            </div>

                            <div class="mt-auto pt-3 d-flex justify-content-between align-items-center gap-2" style="border-top: 1.5px dashed var(--grunge-black);">
                                <div>
                                    <div class="small" style="color: var(--grunge-grey);">Mulai dari</div>
                                    <div class="fw-bold fs-5 price-figure"><?= format_rupiah($ev['min_price']) ?></div>
                                </div>
                                <a href="<?= base_url('/events/' . $ev['slug']) ?>" class="btn btn-tiketin btn-sm px-3">
                                    Beli Tiket
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
