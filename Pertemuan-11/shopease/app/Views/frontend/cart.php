<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-3">Keranjang Belanja</h1>

<?php if (empty($items)): ?>
  <div class="se-card se-card-pad text-center py-5">
    <h2 class="h6 mb-1">Keranjang Anda masih kosong</h2>
    <p class="text-muted small mb-3">Jelajahi katalog dan tambahkan produk yang ingin Anda pesan.</p>
    <a href="<?= site_url('catalog') ?>" class="se-btn se-btn-primary">Lihat Katalog</a>
  </div>
<?php else: ?>
  <div class="row g-4 align-items-start">
    <div class="col-12 col-lg-8">
      <div class="se-card overflow-hidden">
        <div class="table-responsive">
          <table class="se-table">
            <thead>
              <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th style="width:170px;">Kuantitas</th>
                <th>Subtotal</th>
                <th style="width:84px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $item): ?>
                <tr>
                  <td>
                    <a href="<?= site_url('product/' . $item['slug']) ?>" class="fw-semibold text-decoration-none" style="color:var(--se-ink);">
                      <?= esc($item['name']) ?>
                    </a>
                    <div class="small text-muted se-mono">Stok: <?= (int) $item['stock'] ?></div>
                  </td>
                  <td class="se-mono"><?= format_rupiah($item['price']) ?></td>
                  <td>
                    <form method="post" action="<?= site_url('cart/update/' . $item['id']) ?>" class="d-flex gap-1 align-items-center">
                      <?= csrf_field() ?>
                      <input type="number" name="quantity" value="<?= (int) $item['quantity'] ?>" min="1" max="<?= (int) $item['stock'] ?>" class="form-control form-control-sm se-mono" style="width:72px;" aria-label="Kuantitas <?= esc($item['name']) ?>">
                      <button type="submit" class="se-btn se-btn-secondary se-btn-sm">Ubah</button>
                    </form>
                  </td>
                  <td class="se-mono fw-semibold"><?= format_rupiah($item['subtotal']) ?></td>
                  <td>
                    <form method="post" action="<?= site_url('cart/remove/' . $item['id']) ?>">
                      <?= csrf_field() ?>
                      <button type="submit" class="se-btn se-btn-danger se-btn-sm">Hapus</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-12 col-lg-4">
      <div class="se-card se-card-pad">
        <h2 class="h6 mb-3">Ringkasan Keranjang</h2>
        <div class="d-flex justify-content-between mb-2 small">
          <span class="text-muted">Subtotal produk</span>
          <span class="se-mono fw-semibold"><?= format_rupiah($subtotal) ?></span>
        </div>
        <div class="d-flex justify-content-between mb-3 small text-muted">
          <span>Estimasi ongkir</span>
          <span class="se-mono">Rp 15.000</span>
        </div>
        <hr style="border-color:var(--se-border);">
        <div class="d-flex justify-content-between mb-4">
          <span class="fw-semibold">Perkiraan total</span>
          <span class="se-mono fw-bold" style="color:var(--se-accent);"><?= format_rupiah($subtotal + 15000) ?></span>
        </div>
        <a href="<?= site_url('checkout') ?>" class="se-btn se-btn-primary w-100">Lanjut ke Checkout</a>
      </div>
    </div>
  </div>
<?php endif; ?>

<?= $this->endSection() ?>
