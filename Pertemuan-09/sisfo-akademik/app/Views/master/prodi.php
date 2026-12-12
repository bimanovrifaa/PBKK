<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-4">Program Studi</h1>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="sf-card p-4">
      <h2 class="h6 mb-3">Tambah Program Studi</h2>
      <form method="post" action="<?= site_url('prodi') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label for="kode_prodi" class="form-label">Kode Prodi</label>
          <input type="text" id="kode_prodi" name="kode_prodi" class="form-control sf-mono" placeholder="RPL" required>
        </div>
        <div class="mb-3">
          <label for="nama_prodi" class="form-label">Nama Program Studi</label>
          <input type="text" id="nama_prodi" name="nama_prodi" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="id_jurusan" class="form-label">Jurusan</label>
          <select id="id_jurusan" name="id_jurusan" class="form-select" required>
            <?php foreach ($jurusan as $j): ?>
              <option value="<?= (int) $j['id_jurusan'] ?>"><?= esc($j['nama_jurusan']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="sf-btn sf-btn-primary w-100">Simpan</button>
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="sf-card overflow-hidden">
      <table class="sf-table">
        <thead><tr><th>Kode</th><th>Program Studi</th><th>Jurusan</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($prodi as $p): ?>
            <tr>
              <td class="sf-mono fw-semibold"><?= esc($p['kode_prodi']) ?></td>
              <td class="fw-medium"><?= esc($p['nama_prodi']) ?></td>
              <td class="text-muted"><?= esc($p['nama_jurusan']) ?></td>
              <td class="text-end">
                <form method="post" action="<?= site_url('prodi/' . $p['id_prodi'] . '/delete') ?>" onsubmit="return confirm('Hapus prodi ini?');">
                  <?= csrf_field() ?>
                  <button type="submit" class="sf-btn sf-btn-danger sf-btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
