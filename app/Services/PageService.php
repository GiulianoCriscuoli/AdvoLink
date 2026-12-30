<?php

namespace App\Services;

use App\Models\Page;
use App\Models\User;
use App\Repositories\PageRepository;
use Illuminate\Database\Eloquent\Collection;

class PageService
{
    public function __construct(
        private PageRepository $pageRepository
    ) {}

    public function listForUser(User $user): Collection
    {
        return $this->pageRepository->allForUser($user);
    }

    public function create(User $user, array $data): Page
    {
        $data['name'] = $data['name'] ?? $user->username ?? $user->name;

        return $this->pageRepository->createForUser($user, $data);
    }

    public function show(User $user, Page $page): Page
    {
        $this->ensureOwner($user, $page);

        return $page;
    }

    public function update(User $user, Page $page, array $data): Page
    {
        $this->ensureOwner($user, $page);

        return $this->pageRepository->update($page->id, $data);
    }

    public function delete(User $user, Page $page): void
    {
        $this->ensureOwner($user, $page);

        $this->pageRepository->delete($page->id);
    }

    /**
     * Só o dono mexe na página. Evita que alguém troque o id na URL e acesse a página de outro (IDOR).
     */
    private function ensureOwner(User $user, Page $page): void
    {
        if ((int) $page->user_id !== $user->id) {
            abort(403);
        }
    }
}
