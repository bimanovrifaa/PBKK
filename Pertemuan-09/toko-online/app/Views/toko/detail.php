<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="mb-3"><a href="<?= site_url('/') ?>" class="small text-decoration-none text-muted">&larr; Kembali ke katalog</a></div>

<div class="tk-card p-4">
  <div class="row g-4 align-items-start">
    <div class="col-md-5">
      <div class="tk-media rounded-3 border" style="border-color:var(--tk-border) !important;">
        <img src="<?= gambar_barang_url($item['gambar']) ?>" alt="<?= esc($item['nama_brg']) ?>">
      </div>
    </div>
    <div class="col-md-7">
      <div class="small text-muted mb-1"><?= esc($item['kategori']) ?></div>
      <h1 class="h3 mb-2"><?= esc($item['nama_brg']) ?></h1>
      <div class="d-flex align-items-baseline gap-3 mb-3">
        <span class="tk-mono h4 fw-bold mb-0" style="color:var(--tk-accent);"><?= rupiah($item['harga']) ?></span>
        <span class="tk-mono small text-muted">Stok: <?= (int) $item['stok'] ?></span>
      </div>
      <p class="text-muted mb-4" style="max-width:65ch;"><?= nl2br(esc($item['keterangan'] ?? '')) ?></p>

      <form method="post" action="<?= site_url('keranjang/tambah/' . $item['id_brg']) ?>">
        <?= csrf_field() ?>
        <button type="submit" class="tk-btn tk-btn-primary" <?= (int) $item['stok'] < 1 ? 'disabled' : '' ?>>Tambah ke Keranjang</button>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
