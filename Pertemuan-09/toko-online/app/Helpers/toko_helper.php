<?php

if (! function_exists('rupiah')) {
    function rupiah(float|int|string $angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('gambar_barang_url')) {
    function gambar_barang_url(?string $file): string
    {
        if ($file && is_file(FCPATH . 'uploads/' . $file)) {
            return base_url('uploads/' . $file);
        }

        return base_url('assets/img/barang-default.svg');
    }
}
