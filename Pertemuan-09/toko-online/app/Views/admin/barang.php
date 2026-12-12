<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-4">Admin — Data Barang</h1>

<div class="row g-4 align-items-start">
  <div class="col-lg-4">
    <div class="tk-card p-4">
      <h2 class="h6 mb-3">Tambah Barang</h2>
      <form method="post" action="<?= site_url('admin/barang') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="mb-2"><label for="nama_brg" class="form-label">Nama Barang</label><input type="text" id="nama_brg" name="nama_brg" class="form-control" required></div>
        <div class="mb-2"><label for="kategori" class="form-label">Kategori</label>
          <select id="kategori" name="kategori" class="form-select" required>
            <?php foreach ($kategoriList as $k): ?><option value="<?= esc($k) ?>"><?= esc($k) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="row g-2 mb-2">
          <div class="col-7"><label for="harga" class="form-label">Harga (IDR)</label><input type="number" id="harga" name="harga" min="0" class="form-control tk-mono" required></div>
          <div class="col-5"><label for="stok" class="form-label">Stok</label><input type="number" id="stok" name="stok" min="0" class="form-control tk-mono" required></div>
        </div>
        <div class="mb-2"><label for="keterangan" class="form-label">Keterangan</label><textarea id="keterangan" name="keterangan" rows="2" class="form-control"></textarea></div>
        <div class="mb-3"><label for="gambar" class="form-label">Gambar (opsional)</label><input type="file" id="gambar" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp"></div>
        <button type="submit" class="tk-btn tk-btn-primary w-100">Simpan Barang</button>
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="tk-card overflow-hidden">
      <div class="table-responsive">
        <table class="tk-table">
          <thead><tr><th>Barang</th><th>Kategori</th><th>Harga</th><th>Stok</th><th class="text-end">Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($barang as $b): ?>
              <tr>
                <td class="fw-semibold"><?= esc($b['nama_brg']) ?></td>
                <td class="text-muted small"><?= esc($b['kategori']) ?></td>
                <td class="tk-mono"><?= rupiah($b['harga']) ?></td>
                <td class="tk-mono"><?= (int) $b['stok'] ?></td>
                <td class="text-end">
                  <form method="post" action="<?= site_url('admin/barang/' . $b['id_brg'] . '/delete') ?>" onsubmit="return confirm('Hapus barang ini?');">
                    <?= csrf_field() ?>
                    <button type="submit" class="tk-btn tk-btn-danger tk-btn-sm">Hapus</button>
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
