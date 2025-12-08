<?php

namespace App\Enum;

enum OrderStatus: string
{
    case Draft = 'Draft';
    case InProgress = 'InProgress';
    case ReadyForPickup = 'ReadyForPickup';
    case Complete = 'Complete';

    public function status(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::InProgress => 'InProgress',
            self::ReadyForPickup => 'ReadyForPickup',
            self::Complete => 'Complete',
        };
    }
}
