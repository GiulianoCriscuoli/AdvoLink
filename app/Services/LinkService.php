<?php

namespace App\Services;

use App\Models\Link;
use App\Models\Page;
use App\Models\User;
use App\Repositories\LinkRepository;
use Illuminate\Database\Eloquent\Collection;

class LinkService
{
    public function __construct(
        private LinkRepository $linkRepository,
        private PageService $pageService
    ) {}

    public function listForPage(User $user, Page $page): Collection
    {
        $this->pageService->ensureOwner($user, $page);

        return $this->linkRepository->allForPage($page);
    }

    public function create(User $user, Page $page, array $data): Link
    {
        $this->pageService->ensureOwner($user, $page);

        return $this->linkRepository->createForPage($page, $data);
    }

    public function show(User $user, Page $page, Link $link): Link
    {
        $this->pageService->ensureOwner($user, $page);

        return $link;
    }

    public function update(User $user, Page $page, Link $link, array $data): Link
    {
        $this->pageService->ensureOwner($user, $page);

        return $this->linkRepository->update($link->id, $data);
    }

    public function delete(User $user, Page $page, Link $link): void
    {
        $this->pageService->ensureOwner($user, $page);

        $this->linkRepository->delete($link->id);
    }
}
