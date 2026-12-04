<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request and require administrator privileges.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()
                ->route('admin.login')
                ->with('warning', 'Для входа в панель администратора выполните авторизацию.');
        }

        if (! $user->isAdmin()) {
            abort(403, 'Доступ к панели управления разрешен только администратору.');
        }

        return $next($request);
    }
}
