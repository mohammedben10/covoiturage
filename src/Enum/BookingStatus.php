<?php

namespace App\Enum;

enum BookingStatus: string
{
    case Confirmed = 'confirmed';
    case CancelledByPassenger = 'cancelled_by_passenger';
    case CancelledByDriver = 'cancelled_by_driver';
}
