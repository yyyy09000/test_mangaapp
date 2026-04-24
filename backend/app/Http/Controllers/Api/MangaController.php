<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MangaResource;
use App\Models\Manga;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MangaController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $mangas = Manga::query()
            ->where('is_published', true)
            ->orderBy('title')
            ->get();

        return MangaResource::collection($mangas);
    }

    public function show(Manga $manga): MangaResource
    {
        abort_unless($manga->is_published, 404);

        $manga->load([
            'chapters' => function ($q) {
                $q->where('is_published', true)->orderByDesc('number');
            },
        ]);

        return new MangaResource($manga);
    }
}
