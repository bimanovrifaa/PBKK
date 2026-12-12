<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
  <div>
    <h1 class="h3 mb-1">Dashboard Administrasi</h1>
    <p class="text-muted small mb-0">Ringkasan katalog, pelanggan, pesanan, dan total penjualan terverifikasi.</p>
  </div>
  <a href="<?= site_url('admin/products/create') ?>" class="se-btn se-btn-primary se-btn-sm">Tambah Produk</a>
</div>

<!-- Single-Row 4-Column Hairline KPI Strip -->
<section class="se-kpi-strip mb-4" aria-label="Ringkasan utama">
  <div class="se-kpi-cell">
    <div class="se-kpi-label">Total Produk</div>
    <div class="se-kpi-value"><?= (int) $totalProducts ?></div>
  </div>
  <div class="se-kpi-cell">
    <div class="se-kpi-label">Total Pelanggan</div>
    <div class="se-kpi-value"><?= (int) $totalCustomers ?></div>
  </div>
  <div class="se-kpi-cell">
    <div class="se-kpi-label">Total Pesanan</div>
    <div class="se-kpi-value"><?= (int) $totalOrders ?></div>
  </div>
  <div class="se-kpi-cell">
    <div class="se-kpi-label">Penjualan Terverifikasi</div>
    <div class="se-kpi-value" style="color:var(--se-accent);"><?= format_rupiah($totalRevenue) ?></div>
  </div>
</section>

<div class="row g-4">
  <!-- Pesanan Terbaru -->
  <div class="col-12 col-xl-8">
    <div class="se-card overflow-hidden">
      <div class="p-3 border-bottom d-flex justify-content-between align-items-center" style="border-color:var(--se-border) !important;">
        <h2 class="h6 mb-0">Pesanan Terbaru</h2>
        <a href="<?= site_url('admin/orders') ?>" class="small text-decoration-none fw-semibold" style="color:var(--se-accent);">Semua pesanan</a>
      </div>
      <?php if (empty($recentOrders)): ?>
        <div class="p-4 text-center text-muted small">Belum ada transaksi pesanan.</div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="se-table">
            <thead>
              <tr>
                <th>No. Order</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentOrders as $order): ?>
                <tr>
                  <td class="se-mono fw-semibold"><?= esc($order['order_number']) ?></td>
                  <td><?= esc($order['customer_name']) ?></td>
                  <td class="se-mono"><?= format_rupiah($order['total']) ?></td>
                  <td><span class="se-status se-status-<?= esc($order['order_status']) ?>"><?= esc(status_label($order['order_status'])) ?></span></td>
                  <td class="text-end"><a href="<?= site_url('admin/orders/' . $order['id']) ?>" class="se-btn se-btn-secondary se-btn-sm">Buka</a></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Rekap Penjualan per Status (FR-019) -->
  <div class="col-12 col-xl-4">
    <div class="se-card se-card-pad">
      <h2 class="h6 mb-3">Rekap per Status Pesanan</h2>
      <?php if (empty($statusBreakdown)): ?>
        <p class="text-muted small mb-0">Belum ada data rekap penjualan.</p>
      <?php else: ?>
        <div class="d-flex flex-column gap-3">
          <?php foreach ($statusBreakdown as $row): ?>
            <div class="d-flex justify-content-between align-items-center pb-2 border-bottom" style="border-color:var(--se-border) !important;">
              <div>
                <span class="se-status se-status-<?= esc($row['order_status']) ?>"><?= esc(status_label($row['order_status'])) ?></span>
                <div class="small text-muted se-mono mt-1"><?= (int) $row['order_count'] ?> pesanan</div>
              </div>
              <div class="se-mono fw-semibold small"><?= format_rupiah($row['total_amount']) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
