<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0F172A; margin: 0; padding: 16px; }
        .ticket-box { border: 2px solid #123B72; border-radius: 10px; overflow: hidden; }
        .header { background: #123B72; color: #ffffff; padding: 18px; }
        .brand { font-size: 20px; font-weight: bold; letter-spacing: 1px; }
        .badge { display: inline-block; background: #F59E0B; color: #0F172A; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: bold; margin-top: 6px; }
        .content { padding: 18px; }
        .event-title { font-size: 18px; font-weight: bold; margin: 0 0 10px 0; color: #123B72; }
        table.info { width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 12px; }
        table.info td { padding: 5px 0; vertical-align: top; }
        .label { color: #64748B; width: 35%; }
        .val { font-weight: bold; }
        .qr-wrap { text-align: center; border-top: 1px dashed #CBD5E1; padding-top: 14px; }
        .qr-wrap img { width: 160px; height: 160px; }
        .code { font-size: 15px; font-weight: bold; color: #123B72; margin-top: 6px; }
        .footer { background: #F1F5F9; padding: 10px 18px; font-size: 10px; color: #475569; text-align: center; }
    </style>
</head>
<body>
<div class="ticket-box">
    <div class="header">
        <div class="brand">TIKETIN &mdash; OFFICIAL E-TICKET</div>
        <div class="badge"><?= esc($ticket['ticket_name']) ?></div>
    </div>
    <div class="content">
        <div class="event-title"><?= esc($ticket['event_name']) ?></div>
        <table class="info">
            <tr><td class="label">Kode Tiket</td><td class="val"><?= esc($ticket['ticket_code']) ?></td></tr>
            <tr><td class="label">Kode Booking</td><td class="val"><?= esc($ticket['booking_code']) ?></td></tr>
            <tr><td class="label">Nama Peserta</td><td class="val"><?= esc($ticket['attendee_name']) ?></td></tr>
            <tr><td class="label">Email</td><td class="val"><?= esc($ticket['attendee_email']) ?></td></tr>
            <tr><td class="label">Tanggal & Waktu</td><td class="val"><?= esc($ticket['event_date']) ?> | <?= substr($ticket['start_time'], 0, 5) ?> - <?= substr($ticket['end_time'], 0, 5) ?> WIB</td></tr>
            <tr><td class="label">Lokasi</td><td class="val"><?= esc($ticket['venue']) ?>, <?= esc($ticket['address']) ?></td></tr>
            <tr><td class="label">Status Validasi</td><td class="val"><?= strtoupper(esc($ticket['status'])) ?></td></tr>
        </table>
        <div class="qr-wrap">
            <img src="<?= $qrDataUri ?>" alt="QR Code">
            <div class="code"><?= esc($ticket['ticket_code']) ?></div>
            <div style="font-size: 10px; color: #64748B; margin-top: 4px;">Tunjukkan QR Code ini kepada petugas saat check-in di lokasi acara.</div>
        </div>
    </div>
    <div class="footer">
        Tiket ini berlaku untuk 1 peserta dan 1 kali check-in. Diterbitkan secara otomatis oleh Sistem TIKETIN pada <?= esc($ticket['issued_at']) ?>.
    </div>
</div>
</body>
</html>
