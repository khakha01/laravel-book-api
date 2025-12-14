<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait Uuid
{
    protected static function bootUuid(): void
    {
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    /**
     * Get the value indicating whether the IDs are incrementing. | Vô hiệu hóa chế độ tự tăng | Vì UUID là chuỗi ngẫu nhiên, không thể tự tăng
     *
     * @return bool
     */
    public function getIncrementing(): bool
    {
        return false;
    }

    /**
     * Get the auto-incrementing key type. | Khai báo kiểu khóa chính là chuỗi (string)
     *
     * @return string
     */
    public function getKeyType(): string
    {
        return 'string';
    }
}
