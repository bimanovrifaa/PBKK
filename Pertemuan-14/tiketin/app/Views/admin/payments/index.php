<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h3 class="fw-bold mb-4">Data Pembayaran</h3>
<div class="card stat-card p-4 bg-white">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Referensi</th>
                    <th>Kode Booking</th>
                    <th>Acara</th>
                    <th>Pemesan</th>
                    <th>Metode</th>
                    <th>Nominal</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $p): ?>
                    <tr>
                        <td class="fw-bold"><?= esc($p['payment_reference']) ?></td>
                        <td class="small"><?= esc($p['booking_code']) ?></td>
                        <td><?= esc($p['event_name']) ?></td>
                        <td><?= esc($p['customer_name']) ?></td>
                        <td class="text-uppercase small"><?= esc(str_replace('_', ' ', $p['payment_method'])) ?></td>
                        <td class="fw-bold text-primary"><?= format_rupiah($p['amount']) ?></td>
                        <td><?= status_badge($p['payment_status']) ?></td>
                        <td class="text-end">
                            <?php if ($p['payment_status'] === 'pending'): ?>
                                <form action="<?= base_url('/admin/payments/' . $p['payment_reference'] . '/verify') ?>" method="post" onsubmit="return confirm('Verifikasi pembayaran ini sebagai LUNAS dan terbitkan E-Ticket?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-success btn-sm">Verifikasi Lunas</button>
                                </form>
                            <?php else: ?>
                                <span class="small text-muted"><?= esc($p['paid_at'] ?: '-') ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
