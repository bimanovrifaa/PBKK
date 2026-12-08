<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row align-items-center mb-4 g-3">
        <div class="col-md-6">
            <h2 class="fw-bold mb-1">Jelajahi Semua Event</h2>
            <p class="text-muted mb-0">Temukan seminar, konser, festival, pendidikan, dan komunitas pilihanmu.</p>
        </div>
        <div class="col-md-6">
            <form action="<?= base_url('/events') ?>" method="get" class="d-flex gap-2">
                <?php if (! empty($activeCategory)): ?>
                    <input type="hidden" name="kategori" value="<?= esc($activeCategory) ?>">
                <?php endif; ?>
                <input type="text" name="q" class="form-control" placeholder="Cari nama acara atau lokasi..." value="<?= esc($search ?? '') ?>">
                <button type="submit" class="btn btn-tiketin px-4">Cari</button>
            </form>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="<?= base_url('/events') ?>" class="cat-pill <?= empty($activeCategory) ? 'active' : '' ?>">Semua</a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= base_url('/events?kategori=' . urlencode($cat['slug']) . ($search ? '&q=' . urlencode($search) : '')) ?>"
               class="cat-pill <?= ($activeCategory === $cat['slug']) ? 'active' : '' ?>">
                <i class="bi <?= esc($cat['icon'] ?: 'bi-calendar-event') ?> me-1"></i>
                <?= esc($cat['category_name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="row g-4">
        <?php if (empty($events)): ?>
            <div class="col-12">
                <div class="bg-white rounded-4 p-5 text-center shadow-sm">
                    <i class="bi bi-search display-4 text-muted"></i>
                    <h5 class="mt-3 fw-bold">Acara tidak ditemukan</h5>
                    <a href="<?= base_url('/events') ?>" class="btn btn-outline-primary mt-2">Reset Pencarian</a>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($events as $ev): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card event-card h-100 shadow-sm">
                        <?php if (! empty($ev['poster'])): ?>
                            <img src="<?= base_url($ev['poster']) ?>" class="card-img-top object-fit-cover" style="height: 200px;" alt="<?= esc($ev['event_name']) ?>">
                        <?php else: ?>
                            <div class="event-poster-placeholder">
                                <i class="bi <?= esc($ev['category_icon'] ?? 'bi-calendar-event') ?> display-5 mb-2 opacity-75"></i>
                                <span class="badge bg-warning text-dark"><?= esc($ev['category_name']) ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small text-primary fw-semibold"><?= esc($ev['category_name']) ?></span>
                                <span class="badge <?= $ev['total_available'] > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>">
                                    <?= $ev['total_available'] > 0 ? $ev['total_available'] . ' tiket tersisa' : 'Habis' ?>
                                </span>
                            </div>
                            <h5 class="fw-bold mb-2"><?= esc($ev['event_name']) ?></h5>
                            <div class="small text-muted mb-1"><i class="bi bi-calendar3 me-1"></i> <?= format_date_id($ev['event_date']) ?> &bull; <?= substr($ev['start_time'], 0, 5) ?> WIB</div>
                            <div class="small text-muted mb-3"><i class="bi bi-geo-alt me-1"></i> <?= esc($ev['venue']) ?></div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="small text-muted">Mulai dari</div>
                                    <div class="fw-bold text-primary fs-6"><?= format_rupiah($ev['min_price']) ?></div>
                                </div>
                                <a href="<?= base_url('/events/' . $ev['slug']) ?>" class="btn btn-tiketin px-3">Detail & Pesan</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
