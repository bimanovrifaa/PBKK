<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container container-zine py-5">
    <div class="row align-items-end mb-4 g-3 pb-3" style="border-bottom: 2px solid var(--grunge-black);">
        <div class="col-md-6">
            <h1 class="h2 fw-bold mb-1">Katalog Event</h1>
            <p class="mb-0" style="color: var(--grunge-grey);">Pilih acara yang tersedia dan cek sisa kuota secara langsung.</p>
        </div>
        <div class="col-md-6">
            <form action="<?= base_url('/events') ?>" method="get" class="d-flex gap-2">
                <?php if (! empty($activeCategory)): ?>
                    <input type="hidden" name="kategori" value="<?= esc($activeCategory) ?>">
                <?php endif; ?>
                <label for="catalogSearch" class="visually-hidden">Cari acara atau lokasi</label>
                <input id="catalogSearch" type="text" name="q" class="form-control" placeholder="Cari nama acara atau lokasi..." value="<?= esc($search ?? '') ?>">
                <button type="submit" class="btn btn-tiketin px-4">Cari</button>
            </form>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="<?= base_url('/events') ?>" class="cat-pill <?= empty($activeCategory) ? 'active' : '' ?>">Semua</a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= base_url('/events?kategori=' . urlencode($cat['slug']) . ($search ? '&q=' . urlencode($search) : '')) ?>"
               class="cat-pill <?= ($activeCategory === $cat['slug']) ? 'active' : '' ?>">
                <i class="bi <?= esc($cat['icon'] ?: 'bi-calendar-event') ?>"></i>
                <span><?= esc($cat['category_name']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($events)): ?>
        <div class="card p-5 text-center">
            <i class="bi bi-search display-5 mb-2" style="color: var(--grunge-grey);"></i>
            <h2 class="h5 fw-bold">Acara tidak ditemukan</h2>
            <div class="mt-3">
                <a href="<?= base_url('/events') ?>" class="btn btn-outline-primary">Reset Pencarian</a>
            </div>
        </div>
    <?php else: ?>
        <?php
        $tones = ['', 'tone-red', 'tone-olive', 'tone-denim', 'tone-orange'];
        $spans = ['zine-item-featured', 'zine-item-side', 'zine-item-half', 'zine-item-half'];
        ?>
        <div class="zine-grid zine-stagger">
            <?php foreach ($events as $idx => $ev): ?>
                <?php
                $spanClass = $spans[$idx % count($spans)];
                $toneClass = $tones[$idx % count($tones)];
                ?>
                <article class="card event-card h-100 d-flex flex-column zine-reveal <?= $spanClass ?> <?= $idx % 2 === 0 ? 'grunge-tape' : '' ?>">
                    <div class="event-poster-wrap">
                        <?php if (! empty($ev['poster'])): ?>
                            <img src="<?= base_url($ev['poster']) ?>" class="w-100 object-fit-cover" style="height: 200px; filter: contrast(1.06) saturate(0.85);" alt="<?= esc($ev['event_name']) ?>">
                        <?php else: ?>
                            <div class="event-poster-placeholder <?= $toneClass ?>">
                                <span class="stamp-tag mb-2"><?= esc($ev['category_name']) ?></span>
                                <h2 class="h4 fw-bold mb-0" style="color: var(--grunge-paper);"><?= esc($ev['event_name']) ?></h2>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body d-flex flex-column p-3 p-md-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold" style="color: var(--grunge-grey);"><?= esc($ev['category_name']) ?></span>
                            <span class="stamp-tag <?= $ev['total_available'] > 0 ? 'stamp-tag-olive' : 'stamp-tag-red' ?> tabular-nums">
                                <?= $ev['total_available'] > 0 ? $ev['total_available'] . ' tersisa' : 'Habis' ?>
                            </span>
                        </div>
                        <?php if (! empty($ev['poster'])): ?>
                            <h2 class="h5 fw-bold mb-2"><?= esc($ev['event_name']) ?></h2>
                        <?php endif; ?>
                        <div class="small mb-1 tabular-nums"><i class="bi bi-calendar3 me-1"></i> <?= format_date_id($ev['event_date']) ?> &bull; <?= substr($ev['start_time'], 0, 5) ?> WIB</div>
                        <div class="small mb-3" style="color: var(--grunge-grey);"><i class="bi bi-geo-alt-fill me-1" style="color: var(--grunge-red);"></i> <?= esc($ev['venue']) ?></div>
                        <div class="mt-auto pt-3 d-flex justify-content-between align-items-center" style="border-top: 1.5px dashed var(--grunge-black);">
                            <div>
                                <div class="small" style="color: var(--grunge-grey);">Mulai dari</div>
                                <div class="fw-bold fs-5 price-figure"><?= format_rupiah($ev['min_price']) ?></div>
                            </div>
                            <a href="<?= base_url('/events/' . $ev['slug']) ?>" class="btn btn-tiketin px-3">Detail &amp; Pesan</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
