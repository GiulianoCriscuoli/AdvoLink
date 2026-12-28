<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\LinkService;

class LinkController extends Controller
{
    public function __construct(
        private LinkService $linkService
    ) {}
}
