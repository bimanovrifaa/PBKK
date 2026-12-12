<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-3">Checkout Pesanan</h1>

<div class="row g-4 align-items-start">
  <div class="col-12 col-lg-7">
    <!-- Pilih Alamat & Submit Pesanan -->
    <div class="se-card se-card-pad mb-4">
      <h2 class="h6 mb-3">1. Alamat Pengiriman</h2>

      <?php if (empty($addresses)): ?>
        <p class="text-muted small mb-0">Belum ada alamat tersimpan. Tambahkan alamat pengiriman di formulir bawah terlebih dahulu.</p>
      <?php else: ?>
        <form method="post" action="<?= site_url('checkout/process') ?>" id="checkoutForm">
          <?= csrf_field() ?>
          <div class="d-flex flex-column gap-2 mb-3">
            <?php foreach ($addresses as $index => $addr): ?>
              <label class="p-3 rounded-2 border d-flex gap-3 align-items-start" style="border-color:var(--se-border) !important;cursor:pointer;">
                <input type="radio" name="address_id" value="<?= (int) $addr['id'] ?>" <?= ($index === 0 || (int) $addr['is_default'] === 1) ? 'checked' : '' ?> class="mt-1">
                <div>
                  <div class="fw-semibold small"><?= esc($addr['recipient_name']) ?> · <span class="se-mono"><?= esc($addr['phone']) ?></span></div>
                  <div class="small text-muted"><?= esc($addr['address']) ?>, <?= esc($addr['city']) ?>, <?= esc($addr['province']) ?> <?= esc($addr['postal_code']) ?></div>
                </div>
              </label>
            <?php endforeach; ?>
          </div>

          <div class="mb-3">
            <label for="notes" class="form-label">Catatan Pesanan (opsional)</label>
            <textarea id="notes" name="notes" rows="2" class="form-control" placeholder="Misal: titip di pos satpam jika rumah kosong"></textarea>
          </div>

          <button type="submit" class="se-btn se-btn-primary">Buat Pesanan Sekarang</button>
        </form>
      <?php endif; ?>
    </div>

    <!-- Form Tambah Alamat Baru -->
    <div class="se-card se-card-pad">
      <h2 class="h6 mb-3">Tambah Alamat Pengiriman Baru</h2>
      <form method="post" action="<?= site_url('checkout/address') ?>">
        <?= csrf_field() ?>
        <div class="row g-2">
          <div class="col-md-6">
            <label for="recipient_name" class="form-label">Nama Penerima</label>
            <input type="text" id="recipient_name" name="recipient_name" value="<?= old('recipient_name') ?>" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label for="phone" class="form-label">No. Telepon</label>
            <input type="text" id="phone" name="phone" value="<?= old('phone') ?>" class="form-control" required>
          </div>
          <div class="col-12">
            <label for="address" class="form-label">Alamat Lengkap</label>
            <textarea id="address" name="address" rows="2" class="form-control" required><?= old('address') ?></textarea>
          </div>
          <div class="col-md-5">
            <label for="city" class="form-label">Kota / Kabupaten</label>
            <input type="text" id="city" name="city" value="<?= old('city') ?>" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label for="province" class="form-label">Provinsi</label>
            <input type="text" id="province" name="province" value="<?= old('province') ?>" class="form-control" required>
          </div>
          <div class="col-md-3">
            <label for="postal_code" class="form-label">Kode Pos</label>
            <input type="text" id="postal_code" name="postal_code" value="<?= old('postal_code') ?>" class="form-control se-mono" required>
          </div>
        </div>
        <div class="mt-3">
          <button type="submit" class="se-btn se-btn-secondary se-btn-sm">Simpan Alamat</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Ringkasan Pesanan -->
  <div class="col-12 col-lg-5">
    <div class="se-card se-card-pad">
      <h2 class="h6 mb-3">Ringkasan Item</h2>
      <div class="d-flex flex-column gap-2 mb-3">
        <?php foreach ($items as $item): ?>
          <div class="d-flex justify-content-between small">
            <div>
              <div class="fw-medium"><?= esc($item['name']) ?></div>
              <div class="text-muted se-mono"><?= (int) $item['quantity'] ?> × <?= format_rupiah($item['price']) ?></div>
            </div>
            <div class="se-mono fw-semibold"><?= format_rupiah($item['subtotal']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
      <hr style="border-color:var(--se-border);">
      <div class="d-flex justify-content-between small mb-2">
        <span class="text-muted">Subtotal</span>
        <span class="se-mono"><?= format_rupiah($subtotal) ?></span>
      </div>
      <div class="d-flex justify-content-between small mb-3">
        <span class="text-muted">Ongkos kirim (flat)</span>
        <span class="se-mono"><?= format_rupiah($shippingCost) ?></span>
      </div>
      <div class="d-flex justify-content-between fw-bold">
        <span>Total Pembayaran</span>
        <span class="se-mono" style="color:var(--se-accent);"><?= format_rupiah($total) ?></span>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
