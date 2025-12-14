<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string $title
 * @property string $isbn
 * @property int $published_year
 * @property string $status
 * @property int $created_by
 * @property int $updated_by
 * @property \DateTimeInterface $created_at
 * @property \DateTimeInterface $updated_at
 */
class Book extends Model
{
    use Uuid;

    protected $table = 'books';
    protected $fillable = [
        'title',
        'isbn',
        'published_year',
        'status',
        'created_by',
        'updated_by',
    ];

    public static function make(string $title, string $isbn, int $publishedYear, string $status, string $createdBy): static
    {
        return new static([
            'title' => $title,
            'isbn' => $isbn,
            'published_year' => $publishedYear,
            'status' => $status,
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
