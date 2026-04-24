<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MypageController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        $myMangas = Manga::query()
            ->where('user_id', $userId)
            ->where('is_published', true)
            ->whereNotNull('slug')
            ->withCount([
                'chapters',
                'chapters as published_chapters_count' => fn ($q) => $q->where('is_published', true),
            ])
            ->orderByDesc('updated_at')
            ->limit(10)
            ->get();

        return view('mypage', [
            'myMangas' => $myMangas,
        ]);
    }
}

