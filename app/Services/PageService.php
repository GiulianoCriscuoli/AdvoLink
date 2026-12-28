<?php

namespace App\Services;

use App\Repositories\PageRepository;

class PageService
{
    public function __construct(
        private PageRepository $pageRepository
    ) {}
}
