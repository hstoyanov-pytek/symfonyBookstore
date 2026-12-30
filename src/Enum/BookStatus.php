<?php

namespace App\Enum;

enum BookStatus : string
{
    case Available = "Available";
    case Deleted = "Deleted";
    case Unavailable = "Unavailable";

    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }
}
