<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-3">Riwayat Pesanan Saya</h1>

<?php if (empty($orders)): ?>
  <div class="se-card se-card-pad text-center py-5">
    <h2 class="h6 mb-1">Belum ada pesanan</h2>
    <p class="text-muted small mb-3">Pesanan yang Anda buat akan tampil lengkap dengan status pembayaran dan pengiriman di sini.</p>
    <a href="<?= site_url('catalog') ?>" class="se-btn se-btn-primary">Mulai Belanja</a>
  </div>
<?php else: ?>
  <div class="se-card overflow-hidden">
    <div class="table-responsive">
      <table class="se-table">
        <thead>
          <tr>
            <th>No. Pesanan</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status Pesanan</th>
            <th>Pembayaran</th>
            <th>Pengiriman</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $order): ?>
            <tr>
              <td class="se-mono fw-semibold"><?= esc($order['order_number']) ?></td>
              <td class="se-mono small text-muted"><?= esc(date('d M Y H:i', strtotime($order['order_date']))) ?></td>
              <td class="se-mono fw-semibold"><?= format_rupiah($order['total']) ?></td>
              <td><span class="se-status se-status-<?= esc($order['order_status']) ?>"><span class="se-status-dot"></span><?= esc(status_label($order['order_status'])) ?></span></td>
              <td><span class="se-status se-status-<?= esc($order['payment_status'] ?? 'unpaid') ?>"><?= esc(status_label($order['payment_status'] ?? 'unpaid')) ?></span></td>
              <td class="small text-muted"><?= esc($order['courier'] ? $order['courier'] . ' · ' . $order['tracking_number'] : status_label($order['shipment_status'] ?? 'pending')) ?></td>
              <td class="text-end">
                <a href="<?= site_url('orders/' . $order['id']) ?>" class="se-btn se-btn-secondary se-btn-sm">Detail</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php if (! empty($pager)): ?>
    <div class="mt-4 d-flex justify-content-center"><?= $pager->links() ?></div>
  <?php endif; ?>
<?php endif; ?>

<?= $this->endSection() ?>
