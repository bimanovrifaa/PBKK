<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-4">Data Dosen</h1>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="sf-card p-4">
      <h2 class="h6 mb-3">Tambah Dosen</h2>
      <form method="post" action="<?= site_url('dosen') ?>">
        <?= csrf_field() ?>
        <div class="mb-2"><label for="nidn" class="form-label">NIDN</label><input type="text" id="nidn" name="nidn" class="form-control sf-mono" required></div>
        <div class="mb-2"><label for="nama_dosen" class="form-label">Nama Dosen</label><input type="text" id="nama_dosen" name="nama_dosen" class="form-control" required></div>
        <div class="mb-2"><label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
          <select id="jenis_kelamin" name="jenis_kelamin" class="form-select"><option value="Laki-laki">Laki-laki</option><option value="Perempuan">Perempuan</option></select>
        </div>
        <div class="mb-2"><label for="email" class="form-label">Email</label><input type="email" id="email" name="email" class="form-control" required></div>
        <div class="mb-2"><label for="telp" class="form-label">Telepon</label><input type="text" id="telp" name="telp" class="form-control sf-mono" required></div>
        <div class="mb-3"><label for="alamat" class="form-label">Alamat</label><input type="text" id="alamat" name="alamat" class="form-control" required></div>
        <button type="submit" class="sf-btn sf-btn-primary w-100">Simpan</button>
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="sf-card overflow-hidden">
      <div class="table-responsive">
        <table class="sf-table">
          <thead><tr><th>NIDN</th><th>Nama Dosen</th><th>Email</th><th>Telp</th><th class="text-end">Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($dosen as $d): ?>
              <tr>
                <td class="sf-mono fw-semibold"><?= esc($d['nidn']) ?></td>
                <td class="fw-medium"><?= esc($d['nama_dosen']) ?></td>
                <td class="small text-muted"><?= esc($d['email']) ?></td>
                <td class="sf-mono small"><?= esc($d['telp']) ?></td>
                <td class="text-end">
                  <form method="post" action="<?= site_url('dosen/' . $d['nidn'] . '/delete') ?>" onsubmit="return confirm('Hapus dosen ini?');">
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
