<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Page\StorePageRequest;
use App\Http\Requests\Page\UpdatePageRequest;
use App\Models\Page;
use App\Services\PageService;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function __construct(
        private PageService $pageService
    ) {}

    public function index(Request $request)
    {
        return response()->json([
            'pages' => $this->pageService->listForUser($request->user()),
        ]);
    }

    public function store(StorePageRequest $request)
    {
        return response()->json([
            'message' => 'Página criada com sucesso',
            'page' => $this->pageService->create($request->user(), $request->validated()),
        ], 201);
    }

    public function show(Request $request, Page $page)
    {
        return response()->json([
            'page' => $this->pageService->show($request->user(), $page),
        ]);
    }

    public function update(UpdatePageRequest $request, Page $page)
    {
        return response()->json([
            'message' => 'Página atualizada com sucesso',
            'page' => $this->pageService->update($request->user(), $page, $request->validated()),
        ]);
    }

    public function destroy(Request $request, Page $page)
    {
        $this->pageService->delete($request->user(), $page);

        return response()->json([
            'message' => 'Página removida com sucesso',
        ]);
    }
}
