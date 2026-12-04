<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Show the user login form.
     */
    public function show(): View
    {
        return view('auth.login');
    }

    /**
     * Authenticate a registered user or administrator by login and password.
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
                    'login' => 'Неверный логин или пароль. Проверьте введенные данные и попробуйте снова.',
                ]);
        }

        $request->session()->regenerate();

        if ($request->user()?->isAdmin()) {
            return redirect()
                ->route('admin.index')
                ->with('success', 'Вы вошли в панель управления администратора.');
        }

        return redirect()
            ->intended(route('cabinet'))
            ->with('success', 'Вы успешно вошли в личный кабинет.');
    }

    /**
     * Log the user out of the application.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('info', 'Вы вышли из учетной записи.');
    }
}
