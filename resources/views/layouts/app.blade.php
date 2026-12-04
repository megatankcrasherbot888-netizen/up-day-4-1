<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Учусь.РФ — онлайн-курсы дистанционного обучения')</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('home') }}">
                <img src="{{ asset('images/logo-icon.png') }}" alt="Учусь.РФ" width="32" height="26" class="bg-white rounded p-1">
                <span>Учусь.РФ</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Меню">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active fw-medium' : '' }}" href="{{ route('home') }}">Главная</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#courses">Курсы</a>
                    </li>
                    @if(! auth()->check() || ! auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('applications.*') ? 'active fw-medium' : '' }}" href="{{ route('applications.create') }}">Подать заявку</a>
                        </li>
                    @endif
                    @auth
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.*') ? 'active fw-medium' : '' }}" href="{{ route('admin.index') }}">Панель администратора</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('cabinet') ? 'active fw-medium' : '' }}" href="{{ route('cabinet') }}">Личный кабинет</a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Вход</a>
                        <a href="{{ route('register') }}" class="btn btn-light btn-sm text-primary fw-medium">Регистрация</a>
                    @else
                        <span class="navbar-text text-white me-2">
                            {{ auth()->user()->login }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">Выйти</button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @foreach(['success' => 'alert-success', 'error' => 'alert-danger', 'warning' => 'alert-warning', 'info' => 'alert-info'] as $key => $alertClass)
                @if(session($key))
                    <div class="alert {{ $alertClass }} alert-dismissible fade show" role="alert">
                        {{ session($key) }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
                    </div>
                @endif
            @endforeach

            @yield('content')
        </div>
    </main>

    <footer class="bg-accent-dark py-3 mt-4">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="fw-bold">Портал «Учусь.РФ»</div>
                <small class="opacity-75">Дистанционные курсы повышения квалификации, переподготовки и охраны труда</small>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('admin.login') }}" class="text-white text-decoration-underline">
                    <small>Панель администратора</small>
                </a>
                <img src="{{ asset('images/social-soc.png') }}" alt="Социальные сети" height="30" class="bg-white rounded px-1">
            </div>
        </div>
    </footer>

    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
