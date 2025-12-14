<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use Uuid;

    protected $table = 'authors';
    protected $fillable = [
        'name',
        'bio',
        'created_by',
        'updated_by',
    ];

    public static function make(string $name, string $bio, string $createdBy): static
    {
        return new static([
            'name' => $name,
            'bio' => $bio,
            'created_by' => $createdBy,
            'updated_by' => $createdBy
        ]);
    }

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
}
