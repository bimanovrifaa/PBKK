<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-3">Kartu Rencana Studi (KRS)</h1>

<form method="get" action="<?= site_url('krs') ?>" class="sf-card p-3 mb-4">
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
            <?= esc($y['tahun_akademik'] . ' · ' . $y['semester'] . ($y['status'] === 'Aktif' ? ' (Aktif)' : '')) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <button type="submit" class="sf-btn sf-btn-primary w-100">Tampilkan KRS</button>
    </div>
  </div>
</form>

<?php if ($nim !== '' && ! $mhs): ?>
  <div class="sf-card p-4 text-center text-muted small">Mahasiswa dengan NIM <span class="sf-mono"><?= esc($nim) ?></span> tidak ditemukan.</div>
<?php elseif ($mhs): ?>
  <div class="sf-card p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <div class="fw-bold"><?= esc($mhs['nama_lengkap']) ?> <span class="sf-mono text-muted fw-normal ms-1">(<?= esc($mhs['nim']) ?>)</span></div>
      <div class="small text-muted">Program Studi: <?= esc($mhs['nama_prodi']) ?></div>
    </div>
    <form method="post" action="<?= site_url('krs/add') ?>" class="d-flex flex-wrap gap-2 align-items-center">
      <?= csrf_field() ?>
      <input type="hidden" name="nim" value="<?= esc($mhs['nim']) ?>">
      <input type="hidden" name="id_thn_akad" value="<?= (int) $idThn ?>">
      <select name="kode_matakuliah" class="form-select form-select-sm" style="min-width:260px;" required>
        <option value="">Pilih mata kuliah untuk ditambahkan...</option>
        <?php foreach ($mkList as $mk): ?>
          <option value="<?= esc($mk['kode_matakuliah']) ?>"><?= esc($mk['kode_matakuliah'] . ' — ' . $mk['nama_matakuliah'] . ' (' . $mk['sks'] . ' SKS)') ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="sf-btn sf-btn-primary sf-btn-sm">Tambah MK</button>
    </form>
  </div>

  <div class="sf-card overflow-hidden">
    <table class="sf-table">
      <thead><tr><th>Kode MK</th><th>Nama Mata Kuliah</th><th>SKS</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
        <?php $sumSks = 0; foreach ($krsItems as $item): $sumSks += (int) $item['sks']; ?>
          <tr>
            <td class="sf-mono fw-semibold"><?= esc($item['kode_matakuliah']) ?></td>
            <td><?= esc($item['nama_matakuliah']) ?></td>
            <td class="sf-mono"><?= (int) $item['sks'] ?></td>
            <td class="text-end">
              <form method="post" action="<?= site_url('krs/' . $item['id_krs'] . '/delete') ?>">
                <?= csrf_field() ?>
                <button type="submit" class="sf-btn sf-btn-danger sf-btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr style="background:var(--sf-subtle);"><td colspan="2" class="fw-bold px-3 py-2">Total SKS Diambil</td><td class="sf-mono fw-bold px-3 py-2" colspan="2"><?= $sumSks ?> SKS</td></tr>
      </tfoot>
    </table>
  </div>
<?php endif; ?>

<?= $this->endSection() ?>
