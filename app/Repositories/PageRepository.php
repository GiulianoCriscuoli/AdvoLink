<?php

namespace App\Repositories;

use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class PageRepository extends RepositoryBase
{
    public function __construct(Page $model)
    {
        parent::__construct($model);
    }

    public function allForUser(User $user): Collection
    {
        return $user->pages()->get();
    }

    public function createForUser(User $user, array $data): Page
    {
        return $user->pages()->create($data);
    }
}
