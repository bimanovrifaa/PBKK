<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h1 class="h3 mb-4">Input Alamat Pengiriman &amp; Pembayaran</h1>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="tk-card p-4">
      <form method="post" action="<?= site_url('pembayaran/proses') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label for="nama" class="form-label">Nama Lengkap Penerima</label>
          <input type="text" id="nama" name="nama" value="<?= old('nama', session()->get('toko_nama')) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="alamat" class="form-label">Alamat Lengkap</label>
          <textarea id="alamat" name="alamat" rows="3" class="form-control" required><?= old('alamat') ?></textarea>
        </div>
        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label for="jasa_kirim" class="form-label">Jasa Pengiriman</label>
            <select id="jasa_kirim" name="jasa_kirim" class="form-select">
              <option value="JNE">JNE</option>
              <option value="TIKI">TIKI</option>
              <option value="POS Indonesia">POS Indonesia</option>
              <option value="Gojek">Gojek</option>
            </select>
          </div>
          <div class="col-md-6">
            <label for="bank" class="form-label">Pilih Bank</label>
            <select id="bank" name="bank" class="form-select">
              <option value="BCA - 1234567890">BCA - 1234567890</option>
              <option value="BNI - 0987654321">BNI - 0987654321</option>
              <option value="BRI - 1122334455">BRI - 1122334455</option>
              <option value="Mandiri - 5544332211">Mandiri - 5544332211</option>
            </select>
          </div>
        </div>
        <button type="submit" class="tk-btn tk-btn-primary">Pesan Sekarang</button>
      </form>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="tk-card p-4">
      <h2 class="h6 mb-3">Ringkasan Belanja</h2>
      <?php foreach ($cart as $c): ?>
        <div class="d-flex justify-content-between small mb-2">
          <span><?= esc($c['nama_brg']) ?> <span class="tk-mono text-muted">× <?= (int) $c['qty'] ?></span></span>
          <span class="tk-mono"><?= rupiah((float) $c['harga'] * (int) $c['qty']) ?></span>
        </div>
      <?php endforeach; ?>
      <hr>
      <div class="d-flex justify-content-between fw-bold">
        <span>Total Pembayaran</span>
        <span class="tk-mono" style="color:var(--tk-accent);"><?= rupiah($total) ?></span>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
