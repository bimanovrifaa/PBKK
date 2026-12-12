<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-3">Kartu Hasil Studi (KHS)</h1>

<form method="get" action="<?= site_url('khs') ?>" class="sf-card p-3 mb-4">
  <div class="row g-2 align-items-end">
    <div class="col-md-4">
      <label for="nim" class="form-label">NIM Mahasiswa</label>
      <input type="text" id="nim" name="nim" value="<?= esc($nim) ?>" placeholder="Contoh: 5025241194" class="form-control sf-mono" required>
    </div>
    <div class="col-md-5">
      <label for="id_thn_akad" class="form-label">Tahun Akademik</label>
      <select id="id_thn_akad" name="id_thn_akad" class="form-select" required>
        <?php foreach ($years as $y): ?>
          <option value="<?= (int) $y['id_thn_akad'] ?>" <?= ($idThn === (int) $y['id_thn_akad']) ? 'selected' : '' ?>>
            <?= esc($y['tahun_akademik'] . ' · ' . $y['semester']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <button type="submit" class="sf-btn sf-btn-primary w-100">Lihat KHS</button>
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
      <div class="small text-muted">Indeks Prestasi Semester (IPS)</div>
      <div class="sf-mono h4 fw-bold mb-0" style="color:var(--sf-accent);"><?= number_format($ips, 2) ?></div>
    </div>
  </div>

  <div class="sf-card overflow-hidden">
    <table class="sf-table">
      <thead><tr><th>Kode MK</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai</th><th>Bobot</th><th>Mutu</th></tr></thead>
      <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td class="sf-mono fw-semibold"><?= esc($item['kode_matakuliah']) ?></td>
            <td><?= esc($item['nama_matakuliah']) ?></td>
            <td class="sf-mono"><?= (int) $item['sks'] ?></td>
            <td class="sf-mono fw-bold"><?= esc($item['nilai'] ?? '—') ?></td>
            <td class="sf-mono"><?= number_format($item['bobot'], 1) ?></td>
            <td class="sf-mono"><?= number_format($item['mutu'], 1) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr style="background:var(--sf-subtle);"><td colspan="2" class="fw-bold px-3 py-2">Total</td><td class="sf-mono fw-bold px-3 py-2"><?= (int) $totalSks ?></td><td colspan="2"></td><td class="sf-mono fw-bold px-3 py-2"><?= number_format($totalBobot, 1) ?></td></tr>
      </tfoot>
    </table>
  </div>
<?php endif; ?>

<?= $this->endSection() ?>
