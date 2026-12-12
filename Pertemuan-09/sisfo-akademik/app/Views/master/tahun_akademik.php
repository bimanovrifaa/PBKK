<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-4">Tahun Akademik</h1>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="sf-card p-4">
      <h2 class="h6 mb-3">Tambah Tahun Akademik</h2>
      <form method="post" action="<?= site_url('tahun-akademik') ?>">
        <?= csrf_field() ?>
        <div class="mb-3"><label for="tahun_akademik" class="form-label">Tahun Akademik</label><input type="text" id="tahun_akademik" name="tahun_akademik" placeholder="2026/2027" class="form-control sf-mono" required></div>
        <div class="mb-3"><label for="semester" class="form-label">Semester</label>
          <select id="semester" name="semester" class="form-select"><option value="Ganjil">Ganjil</option><option value="Genap">Genap</option></select>
        </div>
        <button type="submit" class="sf-btn sf-btn-primary w-100">Simpan</button>
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="sf-card overflow-hidden">
      <table class="sf-table">
        <thead><tr><th>Tahun</th><th>Semester</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($years as $y): ?>
            <tr>
              <td class="sf-mono fw-semibold"><?= esc($y['tahun_akademik']) ?></td>
              <td><?= esc($y['semester']) ?></td>
              <td><span class="sf-pill <?= $y['status'] === 'Aktif' ? 'sf-pill-active' : 'sf-pill-muted' ?>"><?= esc($y['status']) ?></span></td>
              <td class="text-end">
                <?php if ($y['status'] !== 'Aktif'): ?>
                  <form method="post" action="<?= site_url('tahun-akademik/' . $y['id_thn_akad'] . '/activate') ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="sf-btn sf-btn-secondary sf-btn-sm">Aktifkan</button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
