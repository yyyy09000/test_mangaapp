<?php

use App\Http\Controllers\Admin\ChapterController as AdminChapterController;
use App\Http\Controllers\Admin\MangaController as AdminMangaController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\AuthorFavoriteController;
use App\Http\Controllers\BookshelfController;
use App\Http\Controllers\ChapterController;
use App\Http\Controllers\ChapterLikeController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\MangaController;
use App\Http\Controllers\MangaCommentController;
use App\Http\Controllers\MangaFavoriteController;
use App\Http\Controllers\MypageController;
use App\Http\Controllers\MypageAnalyticsController;
use App\Http\Controllers\MypageDrawController;
use App\Http\Controllers\MypagePostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Web（ブラウザ）
Route::get('/', function () {
    // アプリを開いたとき：
    // - 未ログインならログイン画面へ
    // - ログイン済みならそのままアプリへ
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    if (auth()->user()->is_admin) {
        return redirect()->route('admin.mangas.index');
    }

    return redirect()->route('manga.index');
});

// 公開閲覧（Web）
Route::get('/mangas', [MangaController::class, 'index'])->name('manga.index');
Route::get('/manga/{manga}', [MangaController::class, 'show'])->name('manga.show');
Route::get('/manga/{manga}/chapters/{chapter}', [ChapterController::class, 'show'])->name('chapter.show');
Route::post('/manga/{manga}/comments', [MangaCommentController::class, 'store'])->middleware(['auth'])->name('manga.comments.store');
Route::post('/manga/{manga}/chapters/{chapter}/comments', [MangaCommentController::class, 'storeForChapter'])->middleware(['auth'])->name('chapter.comments.store');
Route::post('/manga/{manga}/chapters/{chapter}/likes/toggle', [ChapterLikeController::class, 'toggle'])->middleware(['auth'])->name('chapter.likes.toggle');
Route::get('/search', [MangaController::class, 'search'])->name('search');
Route::get('/authors', [AuthorController::class, 'index'])->name('author.index');
Route::get('/authors/{author}', [AuthorController::class, 'show'])->name('author.show');
Route::get('/genres', [GenreController::class, 'index'])->name('genre.index');
Route::get('/mypage', [MypageController::class, 'index'])->middleware(['auth'])->name('mypage');
Route::middleware(['auth'])->group(function () {
    Route::get('/mypage/posts', [MypagePostController::class, 'index'])->name('mypage.posts');
    Route::post('/mypage/posts', [MypagePostController::class, 'store'])->name('mypage.posts.store');
    Route::delete('/mypage/posts/{submission}', [MypagePostController::class, 'destroy'])->name('mypage.posts.destroy');
    Route::get('/mypage/draw', [MypageDrawController::class, 'index'])->name('mypage.draw');
    Route::get('/mypage/draw/drafts', [MypageDrawController::class, 'drafts'])->name('mypage.draw.drafts');
    Route::post('/mypage/draw/drafts', [MypageDrawController::class, 'createDraft'])->name('mypage.draw.drafts.create');
    Route::get('/mypage/draw/drafts/{draft}', [MypageDrawController::class, 'showDraft'])->name('mypage.draw.drafts.show');
    Route::post('/mypage/draw/drafts/{draft}', [MypageDrawController::class, 'saveDraft'])->name('mypage.draw.drafts.save');
    Route::delete('/mypage/draw/drafts/{draft}', [MypageDrawController::class, 'destroyDraft'])->name('mypage.draw.drafts.destroy');
    Route::post('/mypage/draw/drafts/{draft}/submit', [MypageDrawController::class, 'submitDraft'])->name('mypage.draw.drafts.submit');

    Route::get('/mypage/analytics', [MypageAnalyticsController::class, 'index'])->name('mypage.analytics');
    Route::get('/mypage/analytics/data', [MypageAnalyticsController::class, 'data'])->name('mypage.analytics.data');
});
Route::middleware(['auth'])->group(function () {
    Route::view('/mypage/settings', 'mypage/settings')->name('mypage.settings');

    Route::get('/mypage/settings/account', function () {
        return view('mypage/settings/account', [
            'user' => request()->user(),
        ]);
    })->name('mypage.settings.account');

    Route::get('/mypage/settings/profile', function () {
        return view('mypage/settings/profile', [
            'user' => request()->user(),
        ]);
    })->name('mypage.settings.profile');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/mypage/bookshelf', [BookshelfController::class, 'index'])->name('mypage.bookshelf');
    Route::post('/favorites/mangas/{manga}', [MangaFavoriteController::class, 'toggle'])->name('favorites.mangas.toggle');
    Route::post('/favorites/authors/{author}', [AuthorFavoriteController::class, 'toggle'])->name('favorites.authors.toggle');
});
Route::get('/mypage/history', function () {
    return redirect()->route('mypage.bookshelf', array_merge(request()->query(), ['shelf' => 'history']));
})->name('mypage.history');
Route::view('/mypage/coins/purchase', 'mypage/coins/purchase')->name('mypage.coins.purchase');
Route::view('/mypage/coins/free', 'mypage/coins/free')->name('mypage.coins.free');
Route::get('/mypage/favorites', function () {
    return redirect()->route('mypage.bookshelf', array_merge(request()->query(), ['shelf' => 'favorites']));
})->name('mypage.favorites');

Route::get('/dashboard', function () {
    return redirect()->route('admin.mangas.index');
})->middleware(['auth', 'verified', 'admin'])->name('dashboard');

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->as('admin.')->group(function () {
    Route::redirect('/', '/admin/mangas');

    Route::resource('mangas', AdminMangaController::class);
    Route::resource('mangas.chapters', AdminChapterController::class);
    Route::resource('mangas.chapters.pages', AdminPageController::class)->except(['show', 'edit', 'update']);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
