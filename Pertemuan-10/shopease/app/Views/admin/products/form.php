<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php $isEdit = ! empty($product); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0"><?= $isEdit ? 'Edit Produk' : 'Tambah Produk Baru' ?></h1>
  <a href="<?= site_url('admin/products') ?>" class="se-btn se-btn-secondary se-btn-sm">Kembali</a>
</div>

<div class="se-card se-card-pad" style="max-width:760px;">
  <form method="post" action="<?= $isEdit ? site_url('admin/products/' . $product['id'] . '/update') : site_url('admin/products') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="row g-3">
      <div class="col-md-8">
        <label for="name" class="form-label">Nama Produk</label>
        <input type="text" id="name" name="name" value="<?= old('name', $product['name'] ?? '') ?>" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label for="category_id" class="form-label">Kategori</label>
        <select id="category_id" name="category_id" class="form-select" required>
          <option value="">Pilih kategori</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>" <?= ((int) old('category_id', $product['category_id'] ?? 0) === (int) $cat['id']) ? 'selected' : '' ?>>
              <?= esc($cat['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-4">
        <label for="price" class="form-label">Harga (IDR)</label>
        <input type="number" id="price" name="price" min="0" step="100" value="<?= old('price', $product['price'] ?? '0') ?>" class="form-control se-mono" required>
      </div>
      <div class="col-md-4">
        <label for="stock" class="form-label">Stok</label>
        <input type="number" id="stock" name="stock" min="0" value="<?= old('stock', $product['stock'] ?? '0') ?>" class="form-control se-mono" required>
      </div>
      <div class="col-md-4">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select">
          <option value="active" <?= old('status', $product['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Aktif</option>
          <option value="inactive" <?= old('status', $product['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
        </select>
      </div>

      <div class="col-12">
        <label for="description" class="form-label">Deskripsi Produk</label>
        <textarea id="description" name="description" rows="4" class="form-control"><?= old('description', $product['description'] ?? '') ?></textarea>
      </div>

      <div class="col-12">
        <label for="image" class="form-label">Gambar Produk (JPG/PNG/WEBP, maks 2MB)</label>
        <input type="file" id="image" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        <?php if ($isEdit && ! empty($product['image'])): ?>
          <div class="mt-2">
            <img src="<?= product_image_url($product['image']) ?>" alt="<?= esc($product['name']) ?>" width="120" class="rounded border">
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="mt-4 d-flex gap-2">
      <button type="submit" class="se-btn se-btn-primary"><?= $isEdit ? 'Perbarui Produk' : 'Simpan Produk' ?></button>
      <a href="<?= site_url('admin/products') ?>" class="se-btn se-btn-secondary">Batal</a>
    </div>
  </form>
</div>

<?= $this->endSection() ?>
