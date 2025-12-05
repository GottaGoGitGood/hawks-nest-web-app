<?php

namespace App\Enum;

enum Reason: string
{
    case PickUpAnExistingOrder = 'Pickup An Existing Order';
    case RegisterForPantryServices = 'Register For Pantry Services';
    case MeetWithPantryStaff = 'Meet With Pantry Staff';
    case Other = 'Other';

    public function status(): string
    {
        return match ($this) {
            self::PickUpAnExistingOrder => 'Pickup An Existing Order',
            self::RegisterForPantryServices => 'Register For Pantry Services',
            self::MeetWithPantryStaff => 'Meet With Pantry Staff',
            self::Other => 'Other',
        };
    }
}
