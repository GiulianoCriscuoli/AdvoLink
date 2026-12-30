<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Link\StoreLinkRequest;
use App\Http\Requests\Link\UpdateLinkRequest;
use App\Models\Link;
use App\Models\Page;
use App\Services\LinkService;
use Illuminate\Http\Request;

/**
 * Rotas aninhadas e "scoped": /pages/{page}/links/{link} só encontra o link se ele for dessa página.
 */
class LinkController extends Controller
{
    public function __construct(
        private LinkService $linkService
    ) {}

    public function index(Request $request, Page $page)
    {
        return response()->json([
            'links' => $this->linkService->listForPage($request->user(), $page),
        ]);
    }

    public function store(StoreLinkRequest $request, Page $page)
    {
        return response()->json([
            'message' => 'Link criado com sucesso',
            'link' => $this->linkService->create($request->user(), $page, $request->validated()),
        ], 201);
    }

    public function show(Request $request, Page $page, Link $link)
    {
        return response()->json([
            'link' => $this->linkService->show($request->user(), $page, $link),
        ]);
    }

    public function update(UpdateLinkRequest $request, Page $page, Link $link)
    {
        return response()->json([
            'message' => 'Link atualizado com sucesso',
            'link' => $this->linkService->update($request->user(), $page, $link, $request->validated()),
        ]);
    }

    public function destroy(Request $request, Page $page, Link $link)
    {
        $this->linkService->delete($request->user(), $page, $link);

        return response()->json([
            'message' => 'Link removido com sucesso',
        ]);
    }
}
