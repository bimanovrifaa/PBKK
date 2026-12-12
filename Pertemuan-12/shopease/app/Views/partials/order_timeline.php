<?php
$status = $order['order_status'] ?? 'pending_payment';
$steps  = [
    ['key' => 'pending_payment',      'label' => 'Checkout'],
    ['key' => 'waiting_verification', 'label' => 'Verifikasi'],
    ['key' => 'processing',           'label' => 'Dikemas'],
    ['key' => 'shipped',              'label' => 'Dikirim'],
    ['key' => 'completed',            'label' => 'Selesai'],
];
$orderRank = [
    'pending_payment'      => 0,
    'waiting_verification' => 1,
    'processing'           => 2,
    'shipped'              => 3,
    'completed'            => 4,
    'cancelled'            => -1,
];
$currentRank = $orderRank[$status] ?? 0;
?>

<?php if ($status === 'cancelled'): ?>
  <div class="se-card p-3 mb-4" style="background:var(--se-crimson-tint);border-color:#fecdd3;">
    <div class="small fw-semibold" style="color:var(--se-crimson);">Pesanan ini telah dibatalkan.</div>
  </div>
<?php else: ?>
  <div class="se-card p-3 mb-4">
    <div class="row g-2 text-center">
      <?php foreach ($steps as $idx => $step): ?>
        <?php $done = $idx <= $currentRank; ?>
        <div class="col">
          <div class="d-flex flex-column align-items-center gap-1">
            <span class="se-mono d-inline-flex align-items-center justify-content-center rounded-circle"
                  style="width:26px;height:26px;font-size:0.75rem;font-weight:700;background:<?= $done ? 'var(--se-accent)' : 'var(--se-subtle)' ?>;color:<?= $done ? '#fff' : 'var(--se-ink-muted)' ?>;">
              <?= $idx + 1 ?>
            </span>
            <span class="small <?= $done ? 'fw-semibold' : 'text-muted' ?>" style="font-size:0.75rem;"><?= esc($step['label']) ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>
