<?php

if (! function_exists('format_rupiah')) {
    function format_rupiah(float|int|string $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('product_image_url')) {
    function product_image_url(?string $filename): string
    {
        if ($filename && is_file(FCPATH . 'uploads/products/' . $filename)) {
            return base_url('uploads/products/' . $filename);
        }

        return base_url('assets/img/product-default.svg');
    }
}

if (! function_exists('status_label')) {
    function status_label(string $status): string
    {
        return match ($status) {
            'pending_payment'      => 'Menunggu Pembayaran',
            'waiting_verification' => 'Menunggu Verifikasi',
            'processing'           => 'Diproses',
            'shipped'              => 'Dikirim',
            'completed'            => 'Selesai',
            'cancelled'            => 'Dibatalkan',
            'unpaid'               => 'Belum Dibayar',
            'submitted'            => 'Bukti Diunggah',
            'verified'             => 'Terverifikasi',
            'rejected'             => 'Ditolak',
            'pending'              => 'Menunggu',
            'packed'               => 'Dikemas',
            'delivered'            => 'Terkirim',
            'active'               => 'Aktif',
            'inactive'             => 'Nonaktif',
            default                => ucfirst(str_replace('_', ' ', $status)),
        };
    }
}
