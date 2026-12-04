<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Show the new user registration page.
     */
    public function show(): View
    {
        return view('auth.register');
    }

    /**
     * Register a new listener account and start an authenticated session.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->safe()->only(['full_name', 'login', 'phone', 'email', 'password']);

        $user = User::query()->create([
            ...$validated,
            'role' => UserRole::User,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('cabinet')
            ->with('success', 'Регистрация успешно завершена! Добро пожаловать на портал «Учусь.РФ».');
    }
}
