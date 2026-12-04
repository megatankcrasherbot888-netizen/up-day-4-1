<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Cash = 'cash';
    case PhoneTransfer = 'phone_transfer';
    case Card = 'card';
    case Invoice = 'invoice';

    public function label(): string
    {
        return match ($this) {
            self::Cash => 'Наличными',
            self::PhoneTransfer => 'Перевод по номеру телефона (СБП)',
            self::Card => 'Банковской картой',
            self::Invoice => 'Безналичный расчет (по счету)',
        };
    }
}
