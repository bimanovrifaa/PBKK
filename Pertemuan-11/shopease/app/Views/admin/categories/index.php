<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-4">Kelola Kategori</h1>

<div class="row g-4 align-items-start">
  <div class="col-12 col-lg-4">
    <div class="se-card se-card-pad">
      <h2 class="h6 mb-3">Tambah Kategori Baru</h2>
      <form method="post" action="<?= site_url('admin/categories') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label for="name" class="form-label">Nama Kategori</label>
          <input type="text" id="name" name="name" value="<?= old('name') ?>" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="description" class="form-label">Deskripsi</label>
          <textarea id="description" name="description" rows="3" class="form-control"><?= old('description') ?></textarea>
        </div>
        <div class="form-check mb-3">
          <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" checked>
          <label class="form-check-label small" for="is_active">Aktifkan di katalog</label>
        </div>
        <button type="submit" class="se-btn se-btn-primary w-100">Simpan Kategori</button>
      </form>
    </div>
  </div>

  <div class="col-12 col-lg-8">
    <div class="se-card overflow-hidden">
      <div class="table-responsive">
        <table class="se-table">
          <thead>
            <tr>
              <th>Kategori</th>
              <th>Status</th>
              <th style="width:260px;">Perbarui / Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($categories as $cat): ?>
              <tr>
                <td>
                  <div class="fw-semibold"><?= esc($cat['name']) ?></div>
                  <div class="small text-muted"><?= esc($cat['description'] ?? '') ?></div>
                </td>
                <td>
                  <span class="se-status <?= (int) $cat['is_active'] ? 'se-status-active' : 'se-status-inactive' ?>">
                    <?= (int) $cat['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                  </span>
                </td>
                <td>
                  <form method="post" action="<?= site_url('admin/categories/' . $cat['id'] . '/update') ?>" class="d-flex flex-wrap gap-1 mb-1">
                    <?= csrf_field() ?>
                    <input type="text" name="name" value="<?= esc($cat['name']) ?>" class="form-control form-control-sm" style="width:130px;" aria-label="Nama kategori">
                    <input type="hidden" name="description" value="<?= esc($cat['description'] ?? '') ?>">
                    <input type="checkbox" name="is_active" value="1" <?= (int) $cat['is_active'] ? 'checked' : '' ?> title="Aktif" class="form-check-input align-self-center mx-1">
                    <button type="submit" class="se-btn se-btn-secondary se-btn-sm">Simpan</button>
                  </form>
                  <form method="post" action="<?= site_url('admin/categories/' . $cat['id'] . '/delete') ?>" onsubmit="return confirm('Hapus kategori ini?');">
                    <?= csrf_field() ?>
                    <button type="submit" class="se-btn se-btn-danger se-btn-sm">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
