<?php

namespace App\Enum;

enum Status: string {
    case Confirmed = 'confirmed';
    case Cancelled = 'cancelled';
}
