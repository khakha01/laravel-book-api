<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string $status
 * @property int $created_by
 * @property int $updated_by
 * @property \DateTimeInterface $created_at
 * @property \DateTimeInterface $updated_at
 */
class Member extends Model
{
    use Uuid;

    protected $table = 'members';
    protected $fillable = [
        'name',
        'email',
        'phone',
        'status',
        'created_by',
        'updated_by',
    ];

    /**
     * @param User $user
     * @return void
     */
    protected User $createdBy;
    protected User $updatedBy;

    public function setCreatedBy(User $user): void
    {
        $this->createdBy = $user;
    }

    public function getCreatedBy(): User
    {
        return $this->createdBy;
    }

    public function setUpdatedBy(User $user): void
    {
        $this->updatedBy = $user;
    }

    public function getUpdatedBy(): User
    {
        return $this->updatedBy;
    }

    public static function make(string $name, string $email, string $phone, string $status, int $createdBy): static
    {
        return new static([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'status' => $status,
            'created_by' => $createdBy,
            'updated_by' => $createdBy
        ]);
    }

}
