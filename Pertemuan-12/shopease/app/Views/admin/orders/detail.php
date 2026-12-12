<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h3 mb-1">Pesanan <span class="se-mono"><?= esc($order['order_number']) ?></span></h1>
    <p class="text-muted small mb-0"><?= esc($order['customer_name']) ?> (<?= esc($order['customer_email']) ?>)</p>
  </div>
  <a href="<?= site_url('admin/orders') ?>" class="se-btn se-btn-secondary se-btn-sm">Kembali</a>
</div>

<?= $this->include('partials/order_timeline') ?>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="se-card overflow-hidden mb-4">
      <div class="p-3 border-bottom fw-semibold small" style="border-color:var(--se-border) !important;">Item Pesanan</div>
      <div class="table-responsive">
        <table class="se-table">
          <thead>
            <tr>
              <th>Produk</th>
              <th>Harga Snapshot</th>
              <th>Qty</th>
              <th class="text-end">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $item): ?>
              <tr>
                <td class="fw-medium"><?= esc($item['product_name']) ?></td>
                <td class="se-mono"><?= format_rupiah($item['price']) ?></td>
                <td class="se-mono"><?= (int) $item['quantity'] ?></td>
                <td class="se-mono text-end fw-semibold"><?= format_rupiah($item['subtotal']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="p-3 border-top" style="border-color:var(--se-border) !important;">
        <div class="d-flex justify-content-between small mb-1"><span class="text-muted">Subtotal</span><span class="se-mono"><?= format_rupiah($order['subtotal']) ?></span></div>
        <div class="d-flex justify-content-between small mb-2"><span class="text-muted">Ongkos Kirim</span><span class="se-mono"><?= format_rupiah($order['shipping_cost']) ?></span></div>
        <div class="d-flex justify-content-between fw-bold"><span>Total</span><span class="se-mono" style="color:var(--se-accent);"><?= format_rupiah($order['total']) ?></span></div>
      </div>
    </div>

    <div class="se-card se-card-pad">
      <h2 class="h6 mb-2">Alamat Pengiriman</h2>
      <div class="small fw-semibold"><?= esc($order['recipient_name']) ?> · <span class="se-mono"><?= esc($order['recipient_phone']) ?></span></div>
      <div class="small text-muted"><?= esc($order['address']) ?>, <?= esc($order['city']) ?>, <?= esc($order['province']) ?> <?= esc($order['postal_code']) ?></div>
      <?php if (! empty($order['notes'])): ?>
        <div class="small mt-2 p-2 rounded" style="background:var(--se-subtle);">Catatan: <?= esc($order['notes']) ?></div>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-lg-5">
    <!-- Verifikasi Pembayaran (Administrator Only) -->
    <div class="se-card se-card-pad mb-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 mb-0">Verifikasi Pembayaran</h2>
        <span class="se-status se-status-<?= esc($payment['payment_status'] ?? 'unpaid') ?>"><?= esc(status_label($payment['payment_status'] ?? 'unpaid')) ?></span>
      </div>

      <?php if (! empty($payment['proof_file'])): ?>
        <p class="small mb-3">
          Metode: <strong><?= esc($payment['method']) ?></strong><br>
          <a href="<?= base_url('uploads/payments/' . $payment['proof_file']) ?>" target="_blank" rel="noopener" style="color:var(--se-accent);font-weight:600;">Buka file bukti pembayaran</a>
        </p>
      <?php else: ?>
        <p class="small text-muted mb-3">Customer belum mengunggah bukti pembayaran.</p>
      <?php endif; ?>

      <?php if (($currentUser['role'] ?? '') === 'administrator'): ?>
        <div class="d-flex gap-2">
          <form method="post" action="<?= site_url('admin/orders/' . $order['id'] . '/verify-payment') ?>" class="flex-fill">
            <?= csrf_field() ?>
            <input type="hidden" name="decision" value="verified">
            <button type="submit" class="se-btn se-btn-primary w-100">Terima Pembayaran</button>
          </form>
          <form method="post" action="<?= site_url('admin/orders/' . $order['id'] . '/verify-payment') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="decision" value="rejected">
            <button type="submit" class="se-btn se-btn-danger">Tolak</button>
          </form>
        </div>
      <?php endif; ?>
    </div>

    <!-- Pembaruan Pengiriman (Admin & Operator) -->
    <div class="se-card se-card-pad mb-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 mb-0">Pengiriman &amp; Nomor Resi</h2>
        <span class="se-status se-status-<?= esc($shipment['shipment_status'] ?? 'pending') ?>"><?= esc(status_label($shipment['shipment_status'] ?? 'pending')) ?></span>
      </div>

      <form method="post" action="<?= site_url('admin/orders/' . $order['id'] . '/shipment') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label for="courier" class="form-label">Kurir / Ekspedisi</label>
          <input type="text" id="courier" name="courier" value="<?= esc($shipment['courier'] ?? '') ?>" placeholder="JNE / J&T / SiCepat" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="tracking_number" class="form-label">Nomor Resi</label>
          <input type="text" id="tracking_number" name="tracking_number" value="<?= esc($shipment['tracking_number'] ?? '') ?>" class="form-control se-mono" required>
        </div>
        <div class="mb-3">
          <label for="shipment_status" class="form-label">Status Pengiriman</label>
          <select id="shipment_status" name="shipment_status" class="form-select">
            <?php foreach (['pending', 'packed', 'shipped', 'delivered'] as $st): ?>
              <option value="<?= $st ?>" <?= ($shipment['shipment_status'] ?? 'pending') === $st ? 'selected' : '' ?>><?= esc(status_label($st)) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="se-btn se-btn-primary w-100">Simpan Pengiriman</button>
      </form>
    </div>

    <?php if (($currentUser['role'] ?? '') === 'administrator' && ! in_array($order['order_status'], ['completed', 'cancelled'], true)): ?>
      <form method="post" action="<?= site_url('admin/orders/' . $order['id'] . '/cancel') ?>" onsubmit="return confirm('Batalkan pesanan ini?');">
        <?= csrf_field() ?>
        <button type="submit" class="se-btn se-btn-danger w-100">Batalkan Pesanan</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
