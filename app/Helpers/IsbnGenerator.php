<?php

namespace App\Helpers;

class IsbnGenerator
{
    public static function generate(): string
    {
        // Các phần cố định giống ISBN quốc tế
        $prefix = "979";     // Prefix hợp lệ
        $group  = "0";     // Mã quốc gia tùy chọn (internal)
        $publisher = "00";   // Mã nhà xuất bản trong hệ thống

        // Tạo mã sách 6 số để tổng cộng = 12 số
        $titleId = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Ghép 12 số đầu
        $raw = $prefix . $group . $publisher . $titleId;

        // Tính check digit
        $sum = 0;
        foreach (str_split($raw) as $i => $digit) {
            $sum += $digit * ($i % 2 === 0 ? 1 : 3);
        }
        $checkDigit = (10 - ($sum % 10)) % 10;

        // ISBN hoàn chỉnh
        return $raw . $checkDigit;
    }
}
