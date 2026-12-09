<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function create(): Response
    {
        return response()->view('admin.login')->header('Cache-Control', 'no-store, private')->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        if (! Auth::attempt([...$request->validated(), 'is_admin' => true])) {
            throw ValidationException::withMessages(['email' => 'The sign-in details could not be verified.']);
        }

        $request->session()->regenerate();
        $intended = $request->session()->pull('url.intended');
        $dashboard = route('admin.dashboard');
        $allowed = is_string($intended) && ($intended === $dashboard || str_starts_with($intended, $dashboard.'/') || str_starts_with($intended, $dashboard.'?'));

        return redirect($allowed ? $intended : $dashboard);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
