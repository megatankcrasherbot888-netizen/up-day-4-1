<?php

namespace App\Enums;

enum PreferredTime: string
{
    case Morning = 'morning';
    case Afternoon = 'afternoon';
    case Evening = 'evening';
    case Flexible = 'flexible';

    public function label(): string
    {
        return match ($this) {
            self::Morning => 'Утро (09:00 – 12:00)',
            self::Afternoon => 'День (13:00 – 16:00)',
            self::Evening => 'Вечер (18:00 – 21:00)',
            self::Flexible => 'Свободный график (дистанционно)',
        };
    }
}
