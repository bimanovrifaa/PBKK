<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-4">Data Jurusan</h1>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="sf-card p-4">
      <h2 class="h6 mb-3">Tambah Jurusan</h2>
      <form method="post" action="<?= site_url('jurusan') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label for="kode_jurusan" class="form-label">Kode Jurusan</label>
          <input type="text" id="kode_jurusan" name="kode_jurusan" class="form-control sf-mono" placeholder="FTEIC" required>
        </div>
        <div class="mb-3">
          <label for="nama_jurusan" class="form-label">Nama Jurusan</label>
          <input type="text" id="nama_jurusan" name="nama_jurusan" class="form-control" required>
        </div>
        <button type="submit" class="sf-btn sf-btn-primary w-100">Simpan</button>
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="sf-card overflow-hidden">
      <table class="sf-table">
        <thead><tr><th>Kode</th><th>Nama Jurusan</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($jurusan as $j): ?>
            <tr>
              <td class="sf-mono fw-semibold"><?= esc($j['kode_jurusan']) ?></td>
              <td><?= esc($j['nama_jurusan']) ?></td>
              <td class="text-end">
                <form method="post" action="<?= site_url('jurusan/' . $j['id_jurusan'] . '/delete') ?>" onsubmit="return confirm('Hapus jurusan ini?');">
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
