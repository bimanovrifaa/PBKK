<?php

if (! function_exists('bobot_nilai')) {
    function bobot_nilai(?string $huruf): float
    {
        return match (strtoupper(trim((string) $huruf))) {
            'A'  => 4.0,
            'AB' => 3.5,
            'B'  => 3.0,
            'BC' => 2.5,
            'C'  => 2.0,
            'D'  => 1.0,
            'E'  => 0.0,
            default => 0.0,
        };
    }
}
