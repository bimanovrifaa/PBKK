<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-4">Data Mahasiswa</h1>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="sf-card p-4">
      <h2 class="h6 mb-3">Tambah Mahasiswa</h2>
      <form method="post" action="<?= site_url('mahasiswa') ?>">
        <?= csrf_field() ?>
        <div class="mb-2"><label for="nim" class="form-label">NIM</label><input type="text" id="nim" name="nim" class="form-control sf-mono" required></div>
        <div class="mb-2"><label for="nama_lengkap" class="form-label">Nama Lengkap</label><input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" required></div>
        <div class="mb-2"><label for="id_prodi" class="form-label">Program Studi</label>
          <select id="id_prodi" name="id_prodi" class="form-select" required>
            <?php foreach ($prodi as $p): ?><option value="<?= (int) $p['id_prodi'] ?>"><?= esc($p['nama_prodi']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="mb-2"><label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
          <select id="jenis_kelamin" name="jenis_kelamin" class="form-select"><option value="Laki-laki">Laki-laki</option><option value="Perempuan">Perempuan</option></select>
        </div>
        <div class="row g-2 mb-2">
          <div class="col-6"><label for="tempat_lahir" class="form-label">Tempat Lahir</label><input type="text" id="tempat_lahir" name="tempat_lahir" class="form-control" required></div>
          <div class="col-6"><label for="tanggal_lahir" class="form-label">Tgl Lahir</label><input type="date" id="tanggal_lahir" name="tanggal_lahir" value="2006-01-01" class="form-control sf-mono" required></div>
        </div>
        <div class="mb-2"><label for="email" class="form-label">Email</label><input type="email" id="email" name="email" class="form-control" required></div>
        <div class="mb-2"><label for="telepon" class="form-label">Telepon</label><input type="text" id="telepon" name="telepon" class="form-control sf-mono" required></div>
        <div class="mb-3"><label for="alamat" class="form-label">Alamat</label><input type="text" id="alamat" name="alamat" class="form-control" required></div>
        <button type="submit" class="sf-btn sf-btn-primary w-100">Simpan</button>
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="sf-card overflow-hidden">
      <div class="table-responsive">
        <table class="sf-table">
          <thead><tr><th>NIM</th><th>Nama</th><th>Program Studi</th><th>Email</th><th class="text-end">Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($mahasiswa as $m): ?>
              <tr>
                <td class="sf-mono fw-semibold"><?= esc($m['nim']) ?></td>
                <td class="fw-medium"><?= esc($m['nama_lengkap']) ?></td>
                <td class="text-muted"><?= esc($m['nama_prodi']) ?></td>
                <td class="small text-muted"><?= esc($m['email']) ?></td>
                <td class="text-end">
                  <form method="post" action="<?= site_url('mahasiswa/' . $m['nim'] . '/delete') ?>" onsubmit="return confirm('Hapus mahasiswa ini?');">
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
