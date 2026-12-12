<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
  <div>
    <h1 class="h3 mb-1">Katalog Produk</h1>
    <p class="text-muted small mb-0">Cari produk, filter kategori, dan urutkan harga dalam satu bilah kontrol.</p>
  </div>
</div>

<!-- Unified Page-Level Control Bar -->
<form method="get" action="<?= site_url('catalog') ?>" class="se-card p-3 mb-4">
  <div class="row g-2 align-items-end">
    <div class="col-12 col-md-5">
      <label for="q" class="form-label">Cari produk</label>
      <input type="search" id="q" name="q" value="<?= esc($search ?? '') ?>" placeholder="Nama atau deskripsi produk..." class="form-control">
    </div>
    <div class="col-6 col-md-3">
      <label for="category" class="form-label">Kategori</label>
      <select id="category" name="category" class="form-select">
        <option value="">Semua kategori</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= (int) $cat['id'] ?>" <?= ((int) ($selectedCategory ?? 0) === (int) $cat['id']) ? 'selected' : '' ?>>
            <?= esc($cat['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-6 col-md-2">
      <label for="sort" class="form-label">Urutkan</label>
      <select id="sort" name="sort" class="form-select">
        <option value="">Terbaru</option>
        <option value="price_asc" <?= ($selectedSort ?? '') === 'price_asc' ? 'selected' : '' ?>>Harga terendah</option>
        <option value="price_desc" <?= ($selectedSort ?? '') === 'price_desc' ? 'selected' : '' ?>>Harga tertinggi</option>
        <option value="name_asc" <?= ($selectedSort ?? '') === 'name_asc' ? 'selected' : '' ?>>Nama A-Z</option>
      </select>
    </div>
    <div class="col-12 col-md-2 d-flex gap-2">
      <button type="submit" class="se-btn se-btn-primary w-100">Terapkan</button>
    </div>
  </div>
</form>

<?php if (empty($products)): ?>
  <div class="se-card se-card-pad text-center py-5">
    <h2 class="h6 mb-1">Tidak ada produk yang cocok</h2>
    <p class="text-muted small mb-3">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
    <a href="<?= site_url('catalog') ?>" class="se-btn se-btn-secondary se-btn-sm">Reset Filter</a>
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

  <?php if (! empty($pager)): ?>
    <div class="mt-4 d-flex justify-content-center">
      <?= $pager->links() ?>
    </div>
  <?php endif; ?>
<?php endif; ?>

<?= $this->endSection() ?>
