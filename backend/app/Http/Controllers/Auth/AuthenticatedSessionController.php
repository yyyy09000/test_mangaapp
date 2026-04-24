<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        // 管理者は「基本は管理画面へ」。
        // ただし、/admin 配下にアクセスしようとして弾かれた（intended が /admin...）場合は intended を優先する。
        if ($user && $user->is_admin) {
            $intended = (string) $request->session()->get('url.intended', '');
            $intendedPath = parse_url($intended, PHP_URL_PATH) ?: '';

            if (str_starts_with($intendedPath, '/admin')) {
                return redirect()->intended(route('admin.mangas.index', absolute: false));
            }

            return redirect()->to(route('admin.mangas.index', absolute: false));
        }

        return redirect()->intended(route('manga.index', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
