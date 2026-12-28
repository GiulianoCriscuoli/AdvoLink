<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PageService;

class PageController extends Controller
{
    public function __construct(
        private PageService $pageService
    ) {}
}
