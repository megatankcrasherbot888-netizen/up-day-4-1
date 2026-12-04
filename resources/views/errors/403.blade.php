@extends('layouts.app')

@section('title', 'Доступ запрещен — Учусь.РФ')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body p-4">
                    <h1 class="h2 text-danger mb-2">Ошибка 403 — Доступ ограничен</h1>
                    <p class="text-muted mb-3">
                        {{ $exception->getMessage() ?: 'У вас недостаточно прав для просмотра этой страницы.' }}
                    </p>
                    <a href="{{ route('home') }}" class="btn btn-primary">На главную</a>
                </div>
            </div>
        </div>
    </div>
@endsection
