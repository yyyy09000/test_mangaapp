<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ChapterResource;
use App\Models\Chapter;
use App\Models\Manga;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ChapterController extends Controller
{
    public function index(Manga $manga): AnonymousResourceCollection
    {
        abort_unless($manga->is_published, 404);

        $chapters = $manga->chapters()
            ->where('is_published', true)
            ->orderByDesc('number')
            ->get();

        return ChapterResource::collection($chapters);
    }

    public function show(Manga $manga, Chapter $chapter): ChapterResource
    {
        abort_unless($manga->is_published, 404);
        if ($chapter->manga_id !== $manga->id) {
            abort(404);
        }
        abort_unless($chapter->is_published, 404);

        $chapter->load(['pages' => fn ($q) => $q->orderBy('number')]);

        return new ChapterResource($chapter);
    }
}
