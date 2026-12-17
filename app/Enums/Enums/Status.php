<?php

namespace App\Enums\Enums;

enum Status: string
{
    case Done = 'Done';
    case Pending = 'Pending';
    case Batal = 'Batal';
    case BelumDijalankan = 'Belum Dijalankan';

    case masihDijalankan = "Masih dijalankan";

    public static function status(): array
    {
        return array_map(fn($status) => $status->value, self::cases());
    }

    public static function transaksi(): array
    {
        return [self::Done->value, self::Pending->value, self::Batal->value];
    }
}
