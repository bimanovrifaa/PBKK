<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-3">Transkrip Nilai Kumulatif</h1>

<form method="get" action="<?= site_url('transkrip') ?>" class="sf-card p-3 mb-4">
  <div class="row g-2 align-items-end">
    <div class="col-md-9">
      <label for="nim" class="form-label">NIM Mahasiswa</label>
      <input type="text" id="nim" name="nim" value="<?= esc($nim) ?>" placeholder="Contoh: 5025241194" class="form-control sf-mono" required>
    </div>
    <div class="col-md-3">
      <button type="submit" class="sf-btn sf-btn-primary w-100">Tampilkan Transkrip</button>
    </div>
  </div>
</form>

<?php if ($mhs): ?>
  <div class="sf-card p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <div class="fw-bold"><?= esc($mhs['nama_lengkap']) ?> <span class="sf-mono text-muted fw-normal">(<?= esc($mhs['nim']) ?>)</span></div>
      <div class="small text-muted"><?= esc($mhs['nama_prodi']) ?></div>
    </div>
    <div class="text-end">
      <div class="small text-muted">IPK Kumulatif (<?= (int) $totalSks ?> SKS)</div>
      <div class="sf-mono h4 fw-bold mb-0" style="color:var(--sf-accent);"><?= number_format($ipk, 2) ?></div>
    </div>
  </div>

  <div class="sf-card overflow-hidden">
    <table class="sf-table">
      <thead><tr><th>Semester</th><th>Kode MK</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai</th><th>Mutu</th></tr></thead>
      <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td class="sf-mono small text-muted"><?= esc($item['tahun_akademik'] . ' ' . $item['semester']) ?></td>
            <td class="sf-mono fw-semibold"><?= esc($item['kode_matakuliah']) ?></td>
            <td><?= esc($item['nama_matakuliah']) ?></td>
            <td class="sf-mono"><?= (int) $item['sks'] ?></td>
            <td class="sf-mono fw-bold"><?= esc($item['nilai'] ?? '—') ?></td>
            <td class="sf-mono"><?= number_format($item['mutu'], 1) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?= $this->endSection() ?>
