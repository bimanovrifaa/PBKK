<?= $this->extend('layouts/storefront') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
  <div>
    <h1 class="h3 mb-1">Dashboard Customer</h1>
    <p class="text-muted small mb-0">Halo, <?= esc($currentUser['name'] ?? '') ?>. Pantau seluruh transaksi dan pesanan aktif Anda di sini.</p>
  </div>
  <a href="<?= site_url('catalog') ?>" class="se-btn se-btn-primary se-btn-sm">Belanja di Katalog</a>
</div>

<section class="se-kpi-strip mb-4" aria-label="Ringkasan pesanan customer">
  <div class="se-kpi-cell">
    <div class="se-kpi-label">Total Pesanan</div>
    <div class="se-kpi-value"><?= (int) $totalOrders ?></div>
  </div>
  <div class="se-kpi-cell">
    <div class="se-kpi-label">Menunggu Bayar / Verifikasi</div>
    <div class="se-kpi-value" style="color:var(--se-amber);"><?= (int) $pendingOrders ?></div>
  </div>
  <div class="se-kpi-cell">
    <div class="se-kpi-label">Sedang Diproses / Dikirim</div>
    <div class="se-kpi-value" style="color:var(--se-cobalt);"><?= (int) $activeOrders ?></div>
  </div>
  <div class="se-kpi-cell">
    <div class="se-kpi-label">Selesai</div>
    <div class="se-kpi-value" style="color:var(--se-emerald);"><?= (int) $completedCount ?></div>
  </div>
</section>

<div class="se-card overflow-hidden">
  <div class="p-3 border-bottom d-flex justify-content-between align-items-center" style="border-color:var(--se-border) !important;">
    <h2 class="h6 mb-0">Pesanan Terbaru Saya</h2>
    <a href="<?= site_url('orders') ?>" class="small fw-semibold text-decoration-none" style="color:var(--se-accent);">Lihat semua</a>
  </div>
  <?php if (empty($recentOrders)): ?>
    <div class="p-5 text-center">
      <p class="fw-semibold mb-1">Belum ada pesanan</p>
      <p class="text-muted small mb-3">Mulai pilih produk dari katalog untuk membuat pesanan pertama Anda.</p>
      <a href="<?= site_url('catalog') ?>" class="se-btn se-btn-primary se-btn-sm">Buka Katalog</a>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="se-table">
        <thead><tr><th>No. Order</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($recentOrders as $o): ?>
            <tr>
              <td class="se-mono fw-semibold"><?= esc($o['order_number']) ?></td>
              <td class="se-mono small text-muted"><?= esc(date('d M Y', strtotime($o['order_date']))) ?></td>
              <td class="se-mono fw-semibold"><?= format_rupiah($o['total']) ?></td>
              <td><span class="se-status se-status-<?= esc($o['order_status']) ?>"><span class="se-status-dot"></span><?= esc(status_label($o['order_status'])) ?></span></td>
              <td class="text-end"><a href="<?= site_url('orders/' . $o['id']) ?>" class="se-btn se-btn-secondary se-btn-sm">Detail</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
