<?php

namespace App\Queries\ListMember;

class ListMemberQuery
{
    public function __construct(public int $page, public int $perPage, public ?string $search = null, public ?string $status = null)
    {
        $this->search = trim($this->search);
        $this->status = trim($this->status);
    }
}
