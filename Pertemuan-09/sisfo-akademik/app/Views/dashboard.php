<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
  <div>
    <h1 class="h3 mb-1">Dashboard Akademik</h1>
    <p class="text-muted small mb-0">
      Tahun Akademik Aktif:
      <span class="sf-pill sf-pill-active sf-mono ms-1">
        <?= $activeYear ? esc($activeYear['tahun_akademik'] . ' · ' . $activeYear['semester']) : 'Belum diatur' ?>
      </span>
    </p>
  </div>
  <a href="<?= site_url('krs?nim=5025241194&id_thn_akad=' . ($activeYear['id_thn_akad'] ?? 2)) ?>" class="sf-btn sf-btn-primary sf-btn-sm">Buka KRS Aktif</a>
</div>

<section class="sf-kpi-strip mb-4">
  <div class="sf-kpi-cell">
    <div class="sf-kpi-label">Mahasiswa</div>
    <div class="sf-kpi-value"><?= (int) $totalMahasiswa ?></div>
  </div>
  <div class="sf-kpi-cell">
    <div class="sf-kpi-label">Program Studi</div>
    <div class="sf-kpi-value"><?= (int) $totalProdi ?></div>
  </div>
  <div class="sf-kpi-cell">
    <div class="sf-kpi-label">Mata Kuliah</div>
    <div class="sf-kpi-value" style="color:var(--sf-accent);"><?= (int) $totalMk ?></div>
  </div>
  <div class="sf-kpi-cell">
    <div class="sf-kpi-label">Dosen</div>
    <div class="sf-kpi-value"><?= (int) $totalDosen ?></div>
  </div>
</section>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="sf-card p-4">
      <h2 class="h6 mb-3">Informasi &amp; Pengumuman Kampus</h2>
      <?php foreach ($informasi as $info): ?>
        <div class="pb-3 mb-3 border-bottom" style="border-color:var(--sf-border) !important;">
          <div class="d-flex justify-content-between align-items-start gap-2">
            <div class="fw-semibold"><?= esc($info['judul_info']) ?></div>
            <form method="post" action="<?= site_url('informasi/' . $info['id_info'] . '/delete') ?>">
              <?= csrf_field() ?>
              <button type="submit" class="sf-btn sf-btn-danger sf-btn-sm">Hapus</button>
            </form>
          </div>
          <p class="small text-muted mb-0 mt-1"><?= esc($info['isi_info']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="sf-card p-4">
      <h2 class="h6 mb-3">Tambah Pengumuman</h2>
      <form method="post" action="<?= site_url('informasi') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label for="judul_info" class="form-label">Judul</label>
          <input type="text" id="judul_info" name="judul_info" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="isi_info" class="form-label">Isi Pengumuman</label>
          <textarea id="isi_info" name="isi_info" rows="3" class="form-control" required></textarea>
        </div>
        <button type="submit" class="sf-btn sf-btn-primary w-100">Publikasikan</button>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
