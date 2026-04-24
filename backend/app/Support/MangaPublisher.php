<?php

namespace App\Support;

use App\Models\Chapter;
use App\Models\Manga;
use App\Models\Page;
use App\Models\User;
use Illuminate\Support\Str;

final class MangaPublisher
{
    /**
     * @param  array<int, string>  $imagePaths public disk paths (relative)
     * @param  array<int, string>  $tags
     * @param  array<int, string>  $genres
     */
    public static function publishFromStoredImages(
        User $user,
        string $title,
        array $tags,
        array $genres,
        array $imagePaths,
        ?Manga $seriesManga = null,
        ?string $chapterTitle = null,
    ): array {
        $title = trim($title) !== '' ? trim($title) : '無題';

        if ($seriesManga) {
            $manga = $seriesManga;
        } else {
            $slug = 'u'.$user->id.'-'.strtolower((string) Str::ulid());

            $manga = Manga::query()->create([
                'user_id' => $user->id,
                'title' => $title,
                'author_name' => $user->name,
                'author_account' => null,
                'genre' => $genres[0] ?? null,
                'genres' => !empty($genres) ? array_values($genres) : null,
                'tags' => !empty($tags) ? array_values($tags) : null,
                'slug' => $slug,
                'description' => null,
                'cover_image_path' => $imagePaths[0] ?? null,
                'is_published' => true,
            ]);
        }

        if (!$manga->cover_image_path && ($imagePaths[0] ?? null)) {
            $manga->forceFill(['cover_image_path' => $imagePaths[0]])->save();
        }

        $nextNumber = (int) (Chapter::query()
            ->where('manga_id', $manga->id)
            ->max('number') ?? 0) + 1;

        $chapter = Chapter::query()->create([
            'manga_id' => $manga->id,
            'number' => $nextNumber,
            'title' => (trim((string) $chapterTitle) !== '' ? trim((string) $chapterTitle) : null),
            'is_published' => true,
            'published_at' => now(),
        ]);

        foreach (array_values($imagePaths) as $i => $path) {
            Page::query()->create([
                'chapter_id' => $chapter->id,
                'number' => $i + 1,
                'image_path' => $path,
                'width' => null,
                'height' => null,
            ]);
        }

        return ['manga' => $manga, 'chapter' => $chapter];
    }
}

