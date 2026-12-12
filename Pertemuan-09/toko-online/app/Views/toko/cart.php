<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-4">Keranjang Belanja</h1>

<?php if (empty($cart)): ?>
  <div class="tk-card p-5 text-center">
    <p class="fw-semibold mb-1">Keranjang masih kosong</p>
    <p class="text-muted small mb-3">Tambahkan barang dari katalog untuk mulai berbelanja.</p>
    <a href="<?= site_url('/') ?>" class="tk-btn tk-btn-primary">Lanjut Belanja</a>
  </div>
<?php else: ?>
  <div class="tk-card overflow-hidden mb-3">
    <div class="table-responsive">
      <table class="tk-table">
        <thead><tr><th>Produk</th><th>Jumlah</th><th>Harga</th><th class="text-end">Subtotal</th></tr></thead>
        <tbody>
          <?php foreach ($cart as $c): ?>
            <tr>
              <td class="fw-medium"><?= esc($c['nama_brg']) ?></td>
              <td class="tk-mono"><?= (int) $c['qty'] ?></td>
              <td class="tk-mono"><?= rupiah($c['harga']) ?></td>
              <td class="tk-mono text-end fw-semibold"><?= rupiah((float) $c['harga'] * (int) $c['qty']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr style="background:var(--tk-subtle);">
            <td colspan="3" class="fw-bold px-3 py-2">Grand Total</td>
            <td class="tk-mono fw-bold text-end px-3 py-2" style="color:var(--tk-accent);"><?= rupiah($total) ?></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <div class="d-flex flex-wrap justify-content-between gap-2">
    <form method="post" action="<?= site_url('keranjang/kosongkan') ?>">
      <?= csrf_field() ?>
      <button type="submit" class="tk-btn tk-btn-danger">Kosongkan Keranjang</button>
    </form>
    <div class="d-flex gap-2">
      <a href="<?= site_url('/') ?>" class="tk-btn tk-btn-secondary">Lanjut Belanja</a>
      <a href="<?= site_url('pembayaran') ?>" class="tk-btn tk-btn-primary">Lanjut Pembayaran</a>
    </div>
  </div>
<?php endif; ?>

<?= $this->endSection() ?>
