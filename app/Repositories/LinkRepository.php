<?php

namespace App\Repositories;

use App\Models\Link;
use App\Models\Page;
use Illuminate\Database\Eloquent\Collection;

class LinkRepository extends RepositoryBase
{
    public function __construct(Link $model)
    {
        parent::__construct($model);
    }

    public function allForPage(Page $page): Collection
    {
        return $page->links()->get();
    }

    public function createForPage(Page $page, array $data): Link
    {
        return $page->links()->create($data);
    }
}
