<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
  <div>
    <h1 class="h3 mb-1">Dashboard Operator</h1>
    <p class="text-muted small mb-0">Antrean pengemasan pesanan, input resi pengiriman, dan pemantauan stok produk.</p>
  </div>
  <a href="<?= site_url('admin/products') ?>" class="se-btn se-btn-primary se-btn-sm">Kelola Produk &amp; Stok</a>
</div>

<section class="se-kpi-strip mb-4" aria-label="Ringkasan operasional">
  <div class="se-kpi-cell">
    <div class="se-kpi-label">Perlu Dikemas</div>
    <div class="se-kpi-value" style="color:var(--se-accent);"><?= (int) $toPackCount ?></div>
  </div>
  <div class="se-kpi-cell">
    <div class="se-kpi-label">Sedang Dikirim</div>
    <div class="se-kpi-value" style="color:var(--se-cobalt);"><?= (int) $shippedCount ?></div>
  </div>
  <div class="se-kpi-cell">
    <div class="se-kpi-label">Stok Menipis (&le; 10)</div>
    <div class="se-kpi-value" style="color:var(--se-amber);"><?= (int) $lowStockCount ?></div>
  </div>
  <div class="se-kpi-cell">
    <div class="se-kpi-label">Total Produk</div>
    <div class="se-kpi-value"><?= (int) $totalProducts ?></div>
  </div>
</section>

<div class="row g-4">
  <div class="col-xl-8">
    <div class="se-card overflow-hidden">
      <div class="p-3 border-bottom d-flex justify-content-between align-items-center" style="border-color:var(--se-border) !important;">
        <h2 class="h6 mb-0">Antrean Pesanan Operasional</h2>
        <a href="<?= site_url('admin/orders') ?>" class="small fw-semibold text-decoration-none" style="color:var(--se-accent);">Semua pesanan</a>
      </div>
      <?php if (empty($queueOrders)): ?>
        <div class="p-4 text-center text-muted small">Tidak ada pesanan dalam antrean saat ini.</div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="se-table">
            <thead><tr><th>No. Order</th><th>Customer</th><th>Status</th><th>Kurir / Resi</th><th></th></tr></thead>
            <tbody>
              <?php foreach ($queueOrders as $o): ?>
                <tr>
                  <td class="se-mono fw-semibold"><?= esc($o['order_number']) ?></td>
                  <td><?= esc($o['customer_name']) ?></td>
                  <td><span class="se-status se-status-<?= esc($o['order_status']) ?>"><?= esc(status_label($o['order_status'])) ?></span></td>
                  <td class="small text-muted"><?= esc($o['courier'] ? $o['courier'] . ' · ' . $o['tracking_number'] : 'Belum diinput') ?></td>
                  <td class="text-end"><a href="<?= site_url('admin/orders/' . $o['id']) ?>" class="se-btn se-btn-secondary se-btn-sm">Proses</a></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-xl-4">
    <div class="se-card se-card-pad">
      <h2 class="h6 mb-3">Produk Stok Menipis</h2>
      <?php if (empty($lowStockItems)): ?>
        <p class="small text-muted mb-0">Semua stok produk aktif dalam kondisi aman.</p>
      <?php else: ?>
        <div class="d-flex flex-column gap-2">
          <?php foreach ($lowStockItems as $item): ?>
            <div class="d-flex justify-content-between align-items-center pb-2 border-bottom small" style="border-color:var(--se-border) !important;">
              <a href="<?= site_url('admin/products/' . $item['id'] . '/edit') ?>" class="text-decoration-none fw-medium" style="color:var(--se-ink);"><?= esc($item['name']) ?></a>
              <span class="se-mono fw-bold" style="color:var(--se-crimson);">Sisa <?= (int) $item['stock'] ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
