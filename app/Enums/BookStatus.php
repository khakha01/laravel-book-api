<?php
namespace App\Enums;

enum BookStatus: string
{
    case AVAILABLE = 'available';
    case LOANED = 'loaned';

    // trả toàn bộ danh sách enum
    public static function values(): array
    {
        return  array_column(self::cases(),'value');
    }

    // Hàm này dùng để hiển thị text cho người dùng
    public function  label(): string
    {
        return match ($this) {
            self::AVAILABLE => 'Available',
            self::LOANED => 'Loaned',
        };
    }
}
