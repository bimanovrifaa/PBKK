<?php

if (! function_exists('format_rupiah')) {
    function format_rupiah(float|int|string $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        $map = [
            'published'        => ['bg-success', 'Published'],
            'draft'            => ['bg-secondary', 'Draft'],
            'archived'         => ['bg-dark', 'Archived'],
            'active'           => ['bg-success', 'Aktif'],
            'inactive'         => ['bg-secondary', 'Nonaktif'],
            'pending'          => ['bg-warning text-dark', 'Menunggu Bayar'],
            'paid'             => ['bg-success', 'Lunas (Paid)'],
            'expired'          => ['bg-secondary', 'Kedaluwarsa'],
            'cancelled'        => ['bg-danger', 'Dibatalkan'],
            'failed'           => ['bg-danger', 'Gagal'],
            'refunded'         => ['bg-info text-dark', 'Refunded'],
            'valid'            => ['bg-success', 'Valid (Siap Dipakai)'],
            'used'             => ['bg-primary', 'Sudah Check-in'],
            'success'          => ['bg-success', 'Check-in Berhasil'],
            'rejected_used'    => ['bg-danger', 'Ditolak (Sudah Dipakai)'],
            'rejected_unpaid'  => ['bg-warning text-dark', 'Ditolak (Belum Lunas)'],
            'rejected_invalid' => ['bg-danger', 'Ditolak (Tidak Valid)'],
        ];

        $cfg = $map[strtolower($status)] ?? ['bg-secondary', ucfirst($status)];
        return '<span class="badge ' . $cfg[0] . '">' . esc($cfg[1]) . '</span>';
    }
}

if (! function_exists('format_date_id')) {
    function format_date_id(?string $date): string
    {
        if (! $date) {
            return '-';
        }
        $ts = strtotime($date);
        if (! $ts) {
            return $date;
        }
        $days   = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        return $days[(int) date('w', $ts)] . ', ' . date('d', $ts) . ' ' . $months[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    }
}
