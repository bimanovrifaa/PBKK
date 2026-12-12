<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h3 mb-1">Pesanan <span class="se-mono"><?= esc($order['order_number']) ?></span></h1>
    <p class="text-muted small mb-0 se-mono"><?= esc(date('d M Y H:i', strtotime($order['order_date']))) ?></p>
  </div>
  <a href="<?= site_url('orders') ?>" class="se-btn se-btn-secondary se-btn-sm">Kembali ke Riwayat</a>
</div>

<!-- Visual Order Timeline (Pertemuan 12) -->
<?= $this->include('partials/order_timeline') ?>

<!-- Status Terpisah (BR-008) -->
<div class="se-card p-3 mb-4">
  <div class="row g-3">
    <div class="col-md-4">
      <div class="small text-muted mb-1">Status Pesanan</div>
      <span class="se-status se-status-<?= esc($order['order_status']) ?>"><span class="se-status-dot"></span><?= esc(status_label($order['order_status'])) ?></span>
    </div>
    <div class="col-md-4">
      <div class="small text-muted mb-1">Status Pembayaran</div>
      <span class="se-status se-status-<?= esc($payment['payment_status'] ?? 'unpaid') ?>"><?= esc(status_label($payment['payment_status'] ?? 'unpaid')) ?></span>
    </div>
    <div class="col-md-4">
      <div class="small text-muted mb-1">Status Pengiriman</div>
      <span class="se-status se-status-<?= esc($shipment['shipment_status'] ?? 'pending') ?>"><?= esc(status_label($shipment['shipment_status'] ?? 'pending')) ?></span>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <!-- Snapshot Order Items -->
    <div class="se-card overflow-hidden mb-4">
      <div class="p-3 border-bottom fw-semibold small" style="border-color:var(--se-border) !important;">Rincian Item (Snapshot Harga)</div>
      <div class="table-responsive">
        <table class="se-table">
          <thead>
            <tr>
              <th>Produk</th>
              <th>Harga</th>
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

    <!-- Alamat & Pengiriman -->
    <div class="se-card se-card-pad">
      <h2 class="h6 mb-2">Alamat &amp; Pengiriman</h2>
      <div class="small mb-1 fw-semibold"><?= esc($order['recipient_name']) ?> · <span class="se-mono"><?= esc($order['recipient_phone']) ?></span></div>
      <div class="small text-muted mb-3"><?= esc($order['address']) ?>, <?= esc($order['city']) ?>, <?= esc($order['province']) ?> <?= esc($order['postal_code']) ?></div>

      <?php if (! empty($shipment['courier'])): ?>
        <div class="p-3 rounded-2 border small" style="background:var(--se-canvas);border-color:var(--se-border) !important;">
          <div>Kurir: <strong><?= esc($shipment['courier']) ?></strong></div>
          <div>No. Resi: <span class="se-mono fw-semibold"><?= esc($shipment['tracking_number']) ?></span></div>
        </div>
      <?php endif; ?>

      <?php if ($order['order_status'] === 'shipped'): ?>
        <form method="post" action="<?= site_url('orders/' . $order['id'] . '/complete') ?>" class="mt-3">
          <?= csrf_field() ?>
          <button type="submit" class="se-btn se-btn-primary">Konfirmasi Pesanan Diterima</button>
        </form>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="se-card se-card-pad">
      <h2 class="h6 mb-2">Pembayaran Manual</h2>
      <p class="small text-muted mb-3">
        Transfer tepat sejumlah <strong class="se-mono" style="color:var(--se-ink);"><?= format_rupiah($order['total']) ?></strong> ke rekening <strong>BCA 1234-5678-90 a.n. ShopEase Store</strong>, lalu unggah bukti transfer di bawah ini.
      </p>

      <?php if (! empty($payment['proof_file'])): ?>
        <div class="p-3 rounded-2 border mb-3 small" style="background:var(--se-canvas);border-color:var(--se-border) !important;">
          <div class="mb-1">Bukti pembayaran terakhir telah diunggah (<span class="se-mono"><?= esc($payment['method']) ?></span>).</div>
          <a href="<?= base_url('uploads/payments/' . $payment['proof_file']) ?>" target="_blank" rel="noopener" style="color:var(--se-accent);font-weight:600;">Lihat file bukti pembayaran</a>
        </div>
      <?php endif; ?>

      <?php if (in_array($order['order_status'], ['pending_payment', 'waiting_verification'], true)): ?>
        <form method="post" action="<?= site_url('orders/' . $order['id'] . '/payment') ?>" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label for="method" class="form-label">Metode Pembayaran</label>
            <select id="method" name="method" class="form-select">
              <option value="Transfer Bank BCA">Transfer Bank BCA</option>
              <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
              <option value="QRIS Manual">QRIS Manual</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="proof" class="form-label">File Bukti Pembayaran (JPG/PNG/PDF, maks 2MB)</label>
            <input type="file" id="proof" name="proof" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
          </div>
          <button type="submit" class="se-btn se-btn-primary w-100">Unggah Bukti Pembayaran</button>
        </form>
      <?php endif; ?>
      <?php if ($order['order_status'] === 'pending_payment'): ?>
        <form method="post" action="<?= site_url('orders/' . $order['id'] . '/cancel') ?>" class="mt-3" onsubmit="return confirm('Batalkan pesanan ini? Stok produk akan dikembalikan.');">
          <?= csrf_field() ?>
          <button type="submit" class="se-btn se-btn-danger w-100">Batalkan Pesanan</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
