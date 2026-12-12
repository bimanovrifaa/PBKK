<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<nav aria-label="Breadcrumb" class="mb-3 small">
  <a href="<?= site_url('catalog') ?>" class="text-decoration-none text-muted">Katalog</a>
  <span class="text-muted mx-1">/</span>
  <span style="color:var(--se-ink);"><?= esc($product['name']) ?></span>
</nav>

<div class="se-card p-4">
  <div class="row g-4 align-items-start">
    <div class="col-12 col-md-5">
      <div class="se-product-media rounded-3 border" style="border-color:var(--se-border) !important;">
        <img src="<?= product_image_url($product['image']) ?>" alt="<?= esc($product['name']) ?>">
      </div>
    </div>

    <div class="col-12 col-md-7">
      <div class="small text-muted mb-1"><?= esc($product['category_name']) ?></div>
      <h1 class="h3 mb-2"><?= esc($product['name']) ?></h1>

      <div class="d-flex align-items-baseline gap-3 mb-3">
        <span class="se-mono h4 fw-bold mb-0" style="color:var(--se-accent);"><?= format_rupiah($product['price']) ?></span>
        <span class="se-mono small text-muted">Stok tersedia: <?= (int) $product['stock'] ?></span>
      </div>

      <p class="text-muted se-prose mb-4"><?= nl2br(esc($product['description'] ?? 'Belum ada deskripsi produk.')) ?></p>

      <?php if ((int) $product['stock'] < 1): ?>
        <div class="p-3 rounded-2 border small" style="background:var(--se-subtle);border-color:var(--se-border) !important;">
          Stok produk sedang habis.
        </div>
      <?php elseif (! empty($currentUser) && $currentUser['role'] === 'customer'): ?>
        <form method="post" action="<?= site_url('cart/add') ?>" class="d-flex flex-wrap align-items-end gap-2">
          <?= csrf_field() ?>
          <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">

          <div style="width:110px;">
            <label for="quantity" class="form-label">Jumlah</label>
            <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?= (int) $product['stock'] ?>" class="form-control se-mono" required>
          </div>

          <button type="submit" class="se-btn se-btn-primary">Tambah ke Keranjang</button>
        </form>
      <?php elseif (empty($currentUser)): ?>
        <a href="<?= site_url('login') ?>" class="se-btn se-btn-primary">Masuk untuk Membeli</a>
      <?php else: ?>
        <a href="<?= site_url('admin/products/' . $product['id'] . '/edit') ?>" class="se-btn se-btn-secondary">Edit Produk di Panel Admin</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
