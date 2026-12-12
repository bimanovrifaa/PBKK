<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0">Kelola Pesanan</h1>
</div>

<form method="get" action="<?= site_url('admin/orders') ?>" class="se-card p-3 mb-4">
  <div class="row g-2 align-items-end">
    <div class="col-md-5">
      <label for="status" class="form-label">Filter status pesanan</label>
      <select id="status" name="status" class="form-select">
        <option value="">Semua status</option>
        <?php foreach (['pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed', 'cancelled'] as $st): ?>
          <option value="<?= $st ?>" <?= ($selectedStatus ?? '') === $st ? 'selected' : '' ?>><?= esc(status_label($st)) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <button type="submit" class="se-btn se-btn-secondary w-100">Terapkan</button>
    </div>
  </div>
</form>

<div class="se-card overflow-hidden">
  <div class="table-responsive">
    <table class="se-table">
      <thead>
        <tr>
          <th>No. Order</th>
          <th>Customer</th>
          <th>Tanggal</th>
          <th>Total</th>
          <th>Pesanan</th>
          <th>Pembayaran</th>
          <th>Pengiriman</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $order): ?>
          <tr>
            <td class="se-mono fw-semibold"><?= esc($order['order_number']) ?></td>
            <td><?= esc($order['customer_name']) ?></td>
            <td class="se-mono small text-muted"><?= esc(date('d M Y', strtotime($order['order_date']))) ?></td>
            <td class="se-mono fw-semibold"><?= format_rupiah($order['total']) ?></td>
            <td><span class="se-status se-status-<?= esc($order['order_status']) ?>"><?= esc(status_label($order['order_status'])) ?></span></td>
            <td><span class="se-status se-status-<?= esc($order['payment_status'] ?? 'unpaid') ?>"><?= esc(status_label($order['payment_status'] ?? 'unpaid')) ?></span></td>
            <td class="small text-muted"><?= esc($order['courier'] ? $order['courier'] . ' (' . $order['tracking_number'] . ')' : status_label($order['shipment_status'] ?? 'pending')) ?></td>
            <td class="text-end">
              <a href="<?= site_url('admin/orders/' . $order['id']) ?>" class="se-btn se-btn-secondary se-btn-sm">Kelola</a>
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

<?= $this->endSection() ?>
