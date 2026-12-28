<?php

namespace App\Repositories;

use App\Models\Page;

class PageRepository extends RepositoryBase
{
    public function __construct(Page $model)
    {
        parent::__construct($model);
    }
}
