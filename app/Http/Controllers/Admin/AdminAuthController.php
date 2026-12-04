<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    /**
     * Display the dedicated administrator login page.
     */
    public function show(Request $request): View|RedirectResponse
    {
        if ($request->user()?->isAdmin()) {
            return redirect()->route('admin.index');
        }

        return view('admin.login');
    }

    /**
     * Authenticate an administrator account (e.g. Admin26 / Demo20).
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = [
            'login' => $request->string('login')->toString(),
            'password' => $request->string('password')->toString(),
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('login', 'remember'))
                ->withErrors([
                    'login' => 'Неверный логин или пароль администратора.',
                ]);
        }

        if (! $request->user()?->isAdmin()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('login'))
                ->withErrors([
                    'login' => 'У указанной учетной записи отсутствуют права администратора.',
                ]);
        }

        $request->session()->regenerate();

        return redirect()
            ->route('admin.index')
            ->with('success', 'Добро пожаловать в панель управления администратора.');
    }
}
