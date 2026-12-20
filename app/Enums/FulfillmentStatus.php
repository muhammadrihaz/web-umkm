<?php

namespace App\Enums;

enum FulfillmentStatus: string
{
    case Unfulfilled = 'unfulfilled';
    case Preparing = 'preparing';
    case ReadyForPickup = 'ready_for_pickup';
    case PickedUp = 'picked_up';
    case OutForDelivery = 'out_for_delivery';
    case Delivered = 'delivered';

    public function label(): string
    {
        return match ($this) {
            self::Unfulfilled => 'Belum diproses',
            self::Preparing => 'Sedang disiapkan',
            self::ReadyForPickup => 'Siap diambil',
            self::PickedUp => 'Sudah diambil',
            self::OutForDelivery => 'Dalam pengiriman',
            self::Delivered => 'Sudah diterima',
        };
    }
}
