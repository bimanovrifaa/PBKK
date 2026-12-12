<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-4">Mata Kuliah</h1>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="sf-card p-4">
      <h2 class="h6 mb-3">Tambah Mata Kuliah</h2>
      <form method="post" action="<?= site_url('matakuliah') ?>">
        <?= csrf_field() ?>
        <div class="mb-2">
          <label for="kode_matakuliah" class="form-label">Kode MK</label>
          <input type="text" id="kode_matakuliah" name="kode_matakuliah" class="form-control sf-mono" placeholder="EF234405" required>
        </div>
        <div class="mb-2">
          <label for="nama_matakuliah" class="form-label">Nama Mata Kuliah</label>
          <input type="text" id="nama_matakuliah" name="nama_matakuliah" class="form-control" required>
        </div>
        <div class="row g-2 mb-2">
          <div class="col-6">
            <label for="sks" class="form-label">SKS</label>
            <input type="number" id="sks" name="sks" value="3" min="1" max="6" class="form-control sf-mono" required>
          </div>
          <div class="col-6">
            <label for="semester" class="form-label">Semester</label>
            <input type="number" id="semester" name="semester" value="4" min="1" max="8" class="form-control sf-mono" required>
          </div>
        </div>
        <div class="mb-3">
          <label for="id_prodi" class="form-label">Program Studi</label>
          <select id="id_prodi" name="id_prodi" class="form-select" required>
            <?php foreach ($prodi as $p): ?>
              <option value="<?= (int) $p['id_prodi'] ?>"><?= esc($p['nama_prodi']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="sf-btn sf-btn-primary w-100">Simpan</button>
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="sf-card overflow-hidden">
      <div class="table-responsive">
        <table class="sf-table">
          <thead><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Smt</th><th>Prodi</th><th class="text-end">Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($matakuliah as $m): ?>
              <tr>
                <td class="sf-mono fw-semibold"><?= esc($m['kode_matakuliah']) ?></td>
                <td class="fw-medium"><?= esc($m['nama_matakuliah']) ?></td>
                <td class="sf-mono"><?= (int) $m['sks'] ?></td>
                <td class="sf-mono"><?= (int) $m['semester'] ?></td>
                <td class="text-muted"><?= esc($m['nama_prodi']) ?></td>
                <td class="text-end">
                  <form method="post" action="<?= site_url('matakuliah/' . $m['kode_matakuliah'] . '/delete') ?>" onsubmit="return confirm('Hapus mata kuliah ini?');">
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
</div>

<?= $this->endSection() ?>
