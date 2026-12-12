<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3 mb-1">Detail Invoice <span class="tk-mono">#<?= (int) $invoice['id'] ?></span></h1>
    <p class="text-muted small mb-0"><?= esc($invoice['nama']) ?> · <?= esc($invoice['alamat']) ?> · <?= esc($invoice['jasa_kirim']) ?> · <?= esc($invoice['bank']) ?></p>
  </div>
  <a href="<?= site_url('admin/invoice') ?>" class="tk-btn tk-btn-secondary tk-btn-sm">Kembali</a>
</div>

<div class="tk-card overflow-hidden">
  <table class="tk-table">
    <thead><tr><th>ID Barang</th><th>Nama Produk</th><th>Jumlah</th><th>Harga Satuan</th><th class="text-end">Subtotal</th></tr></thead>
    <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td class="tk-mono">#<?= (int) $it['id_brg'] ?></td>
          <td class="fw-medium"><?= esc($it['nama_brg']) ?></td>
          <td class="tk-mono"><?= (int) $it['jumlah'] ?></td>
          <td class="tk-mono"><?= rupiah($it['harga']) ?></td>
          <td class="tk-mono text-end fw-semibold"><?= rupiah((float) $it['harga'] * (int) $it['jumlah']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr style="background:var(--tk-subtle);">
        <td colspan="4" class="fw-bold px-3 py-2">Grand Total</td>
        <td class="tk-mono fw-bold text-end px-3 py-2" style="color:var(--tk-accent);"><?= rupiah($total) ?></td>
      </tr>
    </tfoot>
  </table>
</div>

<?= $this->endSection() ?>
