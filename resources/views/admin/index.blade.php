@extends('layouts.app')

@section('title', 'Панель управления администратора — Учусь.РФ')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h1 class="mb-0">Панель управления администратора</h1>
        <span class="badge bg-accent-dark px-3 py-2">Администратор: {{ auth()->user()->login }}</span>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="status_filter" class="form-label">Статус</label>
                    <select id="status_filter" name="status" class="form-select">
                        <option value="">Все статусы</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status->value }}" @selected($statusFilter === $status->value)>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label for="search_q" class="form-label">Поиск (ФИО, логин, курс)</label>
                    <input type="text" id="search_q" name="q" value="{{ $searchQuery }}" class="form-control" placeholder="Введите запрос...">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Найти</button>
                    <a href="{{ route('admin.index') }}" class="btn btn-outline-secondary">Сброс</a>
                </div>
            </form>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger mb-3">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-context-gray">
            <strong>Все заявки ({{ $applications->count() }})</strong>
        </div>
        <div class="card-body">
            @if($applications->isEmpty())
                <div class="alert alert-info mb-0">Заявки не найдены.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>№</th>
                                <th>Пользователь</th>
                                <th>Курс</th>
                                <th>Дата и оплата</th>
                                <th>Статус</th>
                                <th>Изменить статус</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($applications as $application)
                                <tr>
                                    <td>{{ $application->id }}</td>
                                    <td>
                                        <div><strong>{{ $application->user->full_name }}</strong></div>
                                        <div><small class="text-muted">{{ $application->user->login }} • {{ $application->user->phone }}</small></div>
                                        <div><small class="text-muted">{{ $application->user->email }}</small></div>
                                    </td>
                                    <td>
                                        <div>{{ $application->course->title }}</div>
                                        <small class="text-muted">{{ $application->course->category->name }}</small>
                                    </td>
                                    <td>
                                        <div>{{ $application->desired_start_date->format('d.m.Y') }}</div>
                                        <div><small class="text-muted">{{ $application->preferred_time->label() }}</small></div>
                                        <div><small>{{ $application->payment_method->label() }}</small></div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $application->status->badgeClass() }}">
                                            {{ $application->status->label() }}
                                        </span>
                                    </td>
                                    <td style="min-width: 230px;">
                                        <form method="POST" action="{{ route('admin.applications.status', $application) }}" class="d-flex flex-column gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <div class="input-group input-group-sm">
                                                <select name="status" class="form-select" aria-label="Статус заявки {{ $application->id }}">
                                                    @foreach($statuses as $status)
                                                        <option value="{{ $status->value }}" @selected($application->status === $status)>
                                                            {{ $status->label() }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn btn-primary">Сохранить</button>
                                            </div>
                                            <input type="text"
                                                   name="admin_comment"
                                                   value="{{ $application->admin_comment }}"
                                                   class="form-control form-control-sm"
                                                   placeholder="Комментарий">
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-context-gray">
            <strong>Отзывы пользователей ({{ $reviews->count() }})</strong>
        </div>
        <div class="card-body">
            @forelse($reviews as $review)
                <div class="border-bottom pb-2 mb-2">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $review->user->full_name }}</strong>
                        <span class="text-warning">{{ str_repeat('★', $review->rating) }}</span>
                    </div>
                    <div><small class="text-muted">{{ $review->course->title }}</small></div>
                    <p class="mb-0">{{ $review->comment }}</p>
                </div>
            @empty
                <p class="text-muted mb-0">Отзывов пока нет.</p>
            @endforelse
        </div>
    </div>
@endsection
