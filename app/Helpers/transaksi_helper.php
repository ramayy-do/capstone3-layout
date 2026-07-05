<?php

if (!function_exists('hitung_biaya_admin')) {
    /**
     * Menghitung Biaya Admin
     * Tarif 0.5% untuk total <= Rp 20.000.000
     * Tarif 0.75% untuk total > Rp 20.000.000
     */
    function hitung_biaya_admin(float $total_harga): float
    {
        if ($total_harga > 20000000) {
            return $total_harga * 0.0075; // 0.75%
        }

        return $total_harga * 0.005; // 0.5%
    }
}

if (!function_exists('hitung_diskon_kupon')) {
    /**
     * Menghitung Diskon Kupon
     * HEMAT = 15%, SUPER = 20%, Tidak valid = 0
     * Dihitung dari total harga awal
     */
    function hitung_diskon_kupon(float $total_harga, ?string $kupon_code): float
    {
        // Memastikan kode kupon menjadi huruf kapital dan tanpa spasi ekstra
        $kode_bersih = strtoupper(trim($kupon_code ?? ''));

        if ($kode_bersih === 'HEMAT') {
            return $total_harga * 0.15; // 15%
        } elseif ($kode_bersih === 'SUPER') {
            return $total_harga * 0.20; // 20%
        }

        return 0; // Jika kode tidak valid atau kosong
    }
}

if (!function_exists('hitung_cashback')) {
    /**
     * Menghitung Cashback
     * Cashback 2% khusus untuk total harga > Rp 10.000.000
     */
    function hitung_cashback(float $total_harga): float
    {
        if ($total_harga > 10000000) {
            return $total_harga * 0.02; // 2%
        }

        return 0;
    }
}
