<?php

use App\Http\Controllers\Api\AuthController as ApiAuthController;
use App\Http\Controllers\Api\ChapterController as ApiChapterController;
use App\Http\Controllers\Api\MangaController as ApiMangaController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/register', [ApiAuthController::class, 'register']);
Route::post('/auth/login', [ApiAuthController::class, 'login']);

Route::middleware('api_token')->group(function () {
    Route::get('/auth/me', [ApiAuthController::class, 'me']);
    Route::post('/auth/logout', [ApiAuthController::class, 'logout']);

    Route::get('/mangas', [ApiMangaController::class, 'index']);
    Route::get('/mangas/{manga:slug}', [ApiMangaController::class, 'show']);
    Route::get('/mangas/{manga:slug}/chapters', [ApiChapterController::class, 'index']);
    Route::get('/mangas/{manga:slug}/chapters/{chapter}', [ApiChapterController::class, 'show']);
});
