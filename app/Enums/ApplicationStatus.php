<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case New = 'new';
    case InProgress = 'in_progress';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Новая',
            self::InProgress => 'Идет обучение',
            self::Completed => 'Обучение завершено',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::New => 'bg-primary text-white',
            self::InProgress => 'bg-warning text-dark',
            self::Completed => 'bg-success text-white',
        };
    }
}
