<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-4">Admin — Daftar Invoice Pesanan</h1>

<div class="tk-card overflow-hidden">
  <div class="table-responsive">
    <table class="tk-table">
      <thead><tr><th>ID</th><th>Nama Pemesan</th><th>Alamat</th><th>Tgl Pesan</th><th>Batas Bayar</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
        <?php if (empty($invoices)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">Belum ada invoice pesanan.</td></tr>
        <?php else: ?>
          <?php foreach ($invoices as $inv): ?>
            <tr>
              <td class="tk-mono fw-semibold">#<?= (int) $inv['id'] ?></td>
              <td class="fw-medium"><?= esc($inv['nama']) ?></td>
              <td class="small text-muted"><?= esc($inv['alamat']) ?></td>
              <td class="tk-mono small"><?= esc($inv['tgl_pesan']) ?></td>
              <td class="tk-mono small"><?= esc($inv['batas_bayar']) ?></td>
              <td class="text-end"><a href="<?= site_url('admin/invoice/' . $inv['id']) ?>" class="tk-btn tk-btn-secondary tk-btn-sm">Detail</a></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
