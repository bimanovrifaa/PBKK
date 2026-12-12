<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-3">Input Nilai Mahasiswa</h1>

<form method="get" action="<?= site_url('nilai') ?>" class="sf-card p-3 mb-4">
  <div class="row g-2 align-items-end">
    <div class="col-md-5">
      <label for="kode_matakuliah" class="form-label">Mata Kuliah</label>
      <select id="kode_matakuliah" name="kode_matakuliah" class="form-select" required>
        <option value="">Pilih Mata Kuliah...</option>
        <?php foreach ($mkList as $mk): ?>
          <option value="<?= esc($mk['kode_matakuliah']) ?>" <?= $kodeMk === $mk['kode_matakuliah'] ? 'selected' : '' ?>>
            <?= esc($mk['kode_matakuliah'] . ' — ' . $mk['nama_matakuliah']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4">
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
      <button type="submit" class="sf-btn sf-btn-primary w-100">Tampilkan Peserta</button>
    </div>
  </div>
</form>

<?php if ($kodeMk !== '' && empty($rows)): ?>
  <div class="sf-card p-4 text-center text-muted small">Belum ada mahasiswa yang mengambil mata kuliah ini pada semester terpilih.</div>
<?php elseif (! empty($rows)): ?>
  <form method="post" action="<?= site_url('nilai/save') ?>" class="sf-card overflow-hidden">
    <?= csrf_field() ?>
    <input type="hidden" name="kode_matakuliah" value="<?= esc($kodeMk) ?>">
    <input type="hidden" name="id_thn_akad" value="<?= (int) $idThn ?>">
    <table class="sf-table">
      <thead><tr><th>NIM</th><th>Nama Mahasiswa</th><th style="width:160px;">Nilai Huruf</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td class="sf-mono fw-semibold"><?= esc($r['nim']) ?></td>
            <td><?= esc($r['nama_lengkap']) ?></td>
            <td>
              <select name="nilai[<?= (int) $r['id_krs'] ?>]" class="form-select form-select-sm sf-mono">
                <?php foreach (['', 'A', 'AB', 'B', 'BC', 'C', 'D', 'E'] as $g): ?>
                  <option value="<?= $g ?>" <?= ($r['nilai'] ?? '') === $g ? 'selected' : '' ?>><?= $g === '' ? '—' : $g ?></option>
                <?php endforeach; ?>
              </select>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="p-3 border-top text-end" style="border-color:var(--sf-border) !important;">
      <button type="submit" class="sf-btn sf-btn-primary">Simpan Semua Nilai</button>
    </div>
  </form>
<?php endif; ?>

<?= $this->endSection() ?>
