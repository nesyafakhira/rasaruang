<?php

namespace App\Support;

class Format
{
    public const PAYMENT_METHOD = [
        'cash_on_counter' => 'Cash on Counter (bayar di kasir)',
        'cash_at_table' => 'Cash at Table (bayar di meja)',
    ];

    public const PAYMENT_STATUS = [
        'unpaid' => 'Belum dibayar',
        'paid' => 'Sudah dibayar',
        'refunded' => 'Dikembalikan',
    ];

    public const ORDER_TYPE = ['dine_in' => 'Dine-in', 'takeaway' => 'Takeaway'];

    public const SPICE = ['none' => 'Tidak pedas', 'mild' => 'Ringan', 'medium' => 'Sedang', 'hot' => 'Pedas'];

    public static function rupiah(int|float|string|null $n): string
    {
        return 'Rp ' . number_format((float) $n, 0, ',', '.');
    }
}
