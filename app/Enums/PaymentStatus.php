<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Unpaid = 'unpaid';
    case Initializing = 'initializing';
    case Pending = 'pending';
    case Challenge = 'challenge';
    case Paid = 'paid';
    case Failed = 'failed';
    case Expired = 'expired';
    case Cancelled = 'cancelled';
    case PartiallyRefunded = 'partially_refunded';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Unpaid => 'Belum dibayar',
            self::Initializing => 'Menyiapkan pembayaran',
            self::Pending => 'Menunggu pembayaran',
            self::Challenge => 'Pembayaran sedang diperiksa',
            self::Paid => 'Lunas',
            self::Failed => 'Pembayaran gagal',
            self::Expired => 'Pembayaran kedaluwarsa',
            self::Cancelled => 'Pembayaran dibatalkan',
            self::PartiallyRefunded => 'Dana dikembalikan sebagian',
            self::Refunded => 'Dana dikembalikan',
        };
    }
}
