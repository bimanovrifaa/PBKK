<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<!-- Crisp Asymmetric Split Hero (1-to-3 Focus Rule) -->
<section class="se-card p-4 p-lg-5 mb-5">
  <div class="row align-items-center g-4">
    <div class="col-lg-7">
      <h1 class="display-6 fw-bold mb-3">Belanja kebutuhan kerja dan kuliah tanpa ribet.</h1>
      <p class="text-muted se-prose mb-4">
        Katalog terpusat dengan stok terpantau, perhitungan harga transparan di sisi server, serta pelacakan status pembayaran dan pengiriman dalam satu tempat.
      </p>
      <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="<?= site_url('catalog') ?>" class="se-btn se-btn-primary">Jelajahi Katalog</a>
        <?php if (empty($currentUser)): ?>
          <a href="<?= site_url('register') ?>" class="se-btn se-btn-secondary">Buat Akun Customer</a>
        <?php endif; ?>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="p-3 rounded-3 border" style="background:var(--se-canvas);border-color:var(--se-border) !important;">
        <div class="small fw-semibold mb-2" style="color:var(--se-ink-secondary);">Kategori Tersedia</div>
        <div class="d-flex flex-column gap-2">
          <?php foreach ($categories as $cat): ?>
            <a href="<?= site_url('catalog?category=' . $cat['id']) ?>" class="d-flex justify-content-between align-items-center p-2 px-3 rounded-2 text-decoration-none bg-white border" style="border-color:var(--se-border) !important;color:var(--se-ink);">
              <span class="fw-medium small"><?= esc($cat['name']) ?></span>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="m9 18 6-6-6-6"/></svg>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Featured Products -->
<section>
  <div class="d-flex justify-content-between align-items-end mb-3">
    <div>
      <h2 class="h4 mb-1">Produk Pilihan</h2>
      <p class="text-muted small mb-0">Menampilkan produk aktif yang siap dipesan.</p>
    </div>
    <a href="<?= site_url('catalog') ?>" class="se-btn se-btn-secondary se-btn-sm">Lihat Semua</a>
  </div>

  <?php if (empty($products)): ?>
    <div class="se-card se-card-pad text-center py-5">
      <p class="fw-semibold mb-1">Belum ada produk aktif</p>
      <p class="text-muted small mb-0">Admin dapat menambahkan produk melalui Panel Admin.</p>
    </div>
  <?php else: ?>
    <div class="row g-3">
      <?php foreach ($products as $p): ?>
        <div class="col-12 col-sm-6 col-lg-3">
          <article class="se-product-card">
            <a href="<?= site_url('product/' . $p['slug']) ?>" class="se-product-media">
              <img src="<?= product_image_url($p['image']) ?>" alt="<?= esc($p['name']) ?>" loading="lazy">
            </a>
            <div class="p-3 d-flex flex-column flex-grow-1">
              <div class="small text-muted mb-1"><?= esc($p['category_name']) ?></div>
              <h3 class="h6 mb-2">
                <a href="<?= site_url('product/' . $p['slug']) ?>" class="text-decoration-none" style="color:var(--se-ink);">
                  <?= esc($p['name']) ?>
                </a>
              </h3>
              <div class="mt-auto pt-2 d-flex justify-content-between align-items-center">
                <span class="se-mono fw-bold" style="color:var(--se-accent);"><?= format_rupiah($p['price']) ?></span>
                <span class="se-mono small text-muted">Stok <?= (int) $p['stock'] ?></span>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?= $this->endSection() ?>
