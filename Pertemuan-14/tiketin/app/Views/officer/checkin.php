<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-qr-code-scan text-primary me-2"></i>Validasi QR Code & Check-in Peserta</h3>
        <p class="text-muted mb-0">Pindai QR Code e-ticket menggunakan kamera atau masukkan kode tiket secara manual.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card stat-card p-4 bg-white mb-4">
            <form action="<?= base_url('/officer/checkin') ?>" method="get" class="mb-3">
                <label class="form-label fw-semibold">Filter Acara (Opsional)</label>
                <select name="event_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Acara yang Ditugaskan</option>
                    <?php foreach ($events as $ev): ?>
                        <option value="<?= (int) $ev['id'] ?>" <?= ($selectedEventId == $ev['id']) ? 'selected' : '' ?>>
                            <?= esc($ev['event_name']) ?> (<?= esc($ev['event_date']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>

            <div id="qr-reader" class="mb-3 overflow-hidden" style="min-height: 220px; background: var(--grunge-black); border: 2px solid var(--grunge-black); border-radius: 4px;"></div>
            <div class="d-flex gap-2 mb-3">
                <button type="button" id="startScanBtn" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-camera-video me-1"></i> Aktifkan Kamera</button>
                <button type="button" id="stopScanBtn" class="btn btn-outline-secondary btn-sm" disabled>Stop</button>
            </div>

            <form action="<?= base_url('/officer/checkin/validate') ?>" method="post" id="manualCheckinForm">
                <?= csrf_field() ?>
                <?php if ($selectedEventId): ?>
                    <input type="hidden" name="event_id" value="<?= (int) $selectedEventId ?>">
                <?php endif; ?>
                <label class="form-label fw-semibold">Input QR Token / Kode Tiket (atau Barcode Scanner)</label>
                <div class="input-group">
                    <input type="text" name="qr_token" id="qrTokenInput" class="form-control" placeholder="Contoh: ETK-MF26-0001 atau QR Token..." required autofocus>
                    <button type="submit" class="btn btn-tiketin">Validasi</button>
                </div>
            </form>

            <?php if ($scan = session()->getFlashdata('scan_result')): ?>
                <div class="mt-4 p-3 rounded-3 border <?= $scan['valid'] ? 'bg-success-subtle border-success' : 'bg-danger-subtle border-danger' ?>">
                    <div class="fw-bold fs-5 <?= $scan['valid'] ? 'text-success' : 'text-danger' ?>">
                        <i class="bi <?= $scan['valid'] ? 'bi-check-circle-fill' : 'bi-x-octagon-fill' ?> me-1"></i>
                        <?= esc($scan['message']) ?>
                    </div>
                    <?php if (! empty($scan['ticket'])): ?>
                        <div class="small mt-2">
                            <div><strong>Kode Tiket:</strong> <?= esc($scan['ticket']['ticket_code']) ?></div>
                            <div><strong>Peserta:</strong> <?= esc($scan['ticket']['attendee_name']) ?> (<?= esc($scan['ticket']['attendee_email']) ?>)</div>
                            <div><strong>Acara:</strong> <?= esc($scan['ticket']['event_name']) ?> &mdash; <?= esc($scan['ticket']['ticket_name']) ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card stat-card p-4 bg-white">
            <h5 class="fw-bold mb-3">Riwayat Check-in Terbaru</h5>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Waktu</th>
                            <th>Kode Tiket</th>
                            <th>Peserta</th>
                            <th>Acara / Kategori</th>
                            <th>Status</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentCheckIns)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada riwayat check-in.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentCheckIns as $ci): ?>
                                <tr>
                                    <td class="small"><?= esc($ci['checkin_time']) ?></td>
                                    <td class="fw-semibold"><?= esc($ci['ticket_code']) ?></td>
                                    <td><?= esc($ci['attendee_name']) ?></td>
                                    <td class="small"><?= esc($ci['event_name']) ?><br><span class="text-muted"><?= esc($ci['ticket_name']) ?></span></td>
                                    <td><?= status_badge($ci['status']) ?></td>
                                    <td class="small"><?= esc($ci['officer_name']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
let html5QrCode = null;
const startBtn = document.getElementById('startScanBtn');
const stopBtn = document.getElementById('stopScanBtn');

startBtn?.addEventListener('click', async () => {
    try {
        html5QrCode = new Html5Qrcode("qr-reader");
        await html5QrCode.start(
            { facingMode: "environment" },
            { fps: 10, qrbox: { width: 200, height: 200 } },
            (decodedText) => {
                document.getElementById('qrTokenInput').value = decodedText;
                html5QrCode.stop();
                document.getElementById('manualCheckinForm').submit();
            }
        );
        startBtn.disabled = true;
        stopBtn.disabled = false;
    } catch (err) {
        alert('Kamera tidak tersedia atau izin ditolak. Gunakan input manual / barcode scanner.');
    }
});

stopBtn?.addEventListener('click', async () => {
    if (html5QrCode) {
        await html5QrCode.stop();
        startBtn.disabled = false;
        stopBtn.disabled = true;
    }
});
</script>
<?= $this->endSection() ?>
