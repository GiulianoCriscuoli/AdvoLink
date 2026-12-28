<?php

namespace App\Services;

use App\Repositories\LinkRepository;

class LinkService
{
    public function __construct(
        private LinkRepository $linkRepository
    ) {}
}
