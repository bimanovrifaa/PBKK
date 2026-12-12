<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
  <div>
    <h1 class="h3 mb-1"><?= $activeKat !== '' ? esc($activeKat) : 'Katalog Toko Online' ?></h1>
    <p class="text-muted small mb-0">Pilih produk, tambahkan ke keranjang, dan selesaikan pesanan dengan cepat.</p>
  </div>

  <form method="get" action="<?= site_url('/') ?>" class="d-flex gap-2">
    <?php if ($activeKat !== ''): ?><input type="hidden" name="kategori" value="<?= esc($activeKat) ?>"><?php endif; ?>
    <input type="search" name="q" value="<?= esc($search ?? '') ?>" placeholder="Cari barang..." class="form-control form-control-sm" style="min-width:220px;">
    <button type="submit" class="tk-btn tk-btn-secondary tk-btn-sm">Cari</button>
  </form>
</div>

<?php if (empty($barang)): ?>
  <div class="tk-card p-5 text-center">
    <p class="fw-semibold mb-1">Tidak ada barang ditemukan</p>
    <p class="text-muted small mb-3">Coba kategori lain atau hapus kata kunci pencarian.</p>
    <a href="<?= site_url('/') ?>" class="tk-btn tk-btn-secondary tk-btn-sm">Tampilkan Semua</a>
  </div>
<?php else: ?>
  <div class="row g-3">
    <?php foreach ($barang as $b): ?>
      <div class="col-12 col-sm-6 col-xl-3">
        <article class="tk-product-card">
          <a href="<?= site_url('barang/' . $b['id_brg']) ?>" class="tk-media">
            <img src="<?= gambar_barang_url($b['gambar']) ?>" alt="<?= esc($b['nama_brg']) ?>" loading="lazy">
          </a>
          <div class="p-3 d-flex flex-column flex-grow-1">
            <div class="small text-muted mb-1"><?= esc($b['kategori']) ?></div>
            <h2 class="h6 mb-2"><a href="<?= site_url('barang/' . $b['id_brg']) ?>" class="text-decoration-none" style="color:var(--tk-ink);"><?= esc($b['nama_brg']) ?></a></h2>
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="tk-mono fw-bold" style="color:var(--tk-accent);"><?= rupiah($b['harga']) ?></span>
              <span class="tk-mono small text-muted">Stok <?= (int) $b['stok'] ?></span>
            </div>
            <div class="mt-auto d-flex gap-2">
              <form method="post" action="<?= site_url('keranjang/tambah/' . $b['id_brg']) ?>" class="flex-fill">
                <?= csrf_field() ?>
                <button type="submit" class="tk-btn tk-btn-primary tk-btn-sm w-100" <?= (int) $b['stok'] < 1 ? 'disabled' : '' ?>>+ Keranjang</button>
              </form>
              <a href="<?= site_url('barang/' . $b['id_brg']) ?>" class="tk-btn tk-btn-secondary tk-btn-sm">Detail</a>
            </div>
          </div>
        </article>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?= $this->endSection() ?>
