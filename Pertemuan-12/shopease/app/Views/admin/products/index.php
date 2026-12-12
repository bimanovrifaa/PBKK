<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0">Kelola Produk</h1>
  <a href="<?= site_url('admin/products/create') ?>" class="se-btn se-btn-primary">Tambah Produk</a>
</div>

<form method="get" action="<?= site_url('admin/products') ?>" class="se-card p-3 mb-4">
  <div class="row g-2 align-items-end">
    <div class="col-md-6">
      <label for="q" class="form-label">Cari nama produk</label>
      <input type="search" id="q" name="q" value="<?= esc($search ?? '') ?>" class="form-control" placeholder="Ketik nama produk...">
    </div>
    <div class="col-md-3">
      <label for="status" class="form-label">Status</label>
      <select id="status" name="status" class="form-select">
        <option value="">Semua status</option>
        <option value="active" <?= ($selectedStatus ?? '') === 'active' ? 'selected' : '' ?>>Aktif</option>
        <option value="inactive" <?= ($selectedStatus ?? '') === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
      </select>
    </div>
    <div class="col-md-3">
      <button type="submit" class="se-btn se-btn-secondary w-100">Filter</button>
    </div>
  </div>
</form>

<div class="se-card overflow-hidden">
  <div class="table-responsive">
    <table class="se-table">
      <thead>
        <tr>
          <th>Produk</th>
          <th>Kategori</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-2">
                <img src="<?= product_image_url($p['image']) ?>" alt="<?= esc($p['name']) ?>" width="44" height="33" class="rounded object-fit-cover border" style="border-color:var(--se-border) !important;">
                <span class="fw-semibold"><?= esc($p['name']) ?></span>
              </div>
            </td>
            <td class="text-muted"><?= esc($p['category_name']) ?></td>
            <td class="se-mono"><?= format_rupiah($p['price']) ?></td>
            <td class="se-mono"><?= (int) $p['stock'] ?></td>
            <td><span class="se-status se-status-<?= esc($p['status']) ?>"><?= esc(status_label($p['status'])) ?></span></td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="<?= site_url('admin/products/' . $p['id'] . '/edit') ?>" class="se-btn se-btn-secondary se-btn-sm">Edit</a>
                <form method="post" action="<?= site_url('admin/products/' . $p['id'] . '/delete') ?>" onsubmit="return confirm('Hapus atau nonaktifkan produk ini?');">
                  <?= csrf_field() ?>
                  <button type="submit" class="se-btn se-btn-danger se-btn-sm">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if (! empty($pager)): ?>
  <div class="mt-4 d-flex justify-content-center"><?= $pager->links() ?></div>
<?php endif; ?>

<?= $this->endSection() ?>
