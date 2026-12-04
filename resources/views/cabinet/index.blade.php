@extends('layouts.app')

@section('title', 'Личный кабинет — Учусь.РФ')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h1 class="mb-0">Личный кабинет</h1>
        <a href="{{ route('applications.create') }}" class="btn btn-primary">Оформить заявку</a>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-context-gray">
            <strong>Мои данные</strong>
        </div>
        <div class="card-body">
            <div class="row gy-2">
                <div class="col-md-6"><strong>ФИО:</strong> {{ $user->full_name }}</div>
                <div class="col-md-6"><strong>Логин:</strong> {{ $user->login }}</div>
                <div class="col-md-6"><strong>Телефон:</strong> {{ $user->phone }}</div>
                <div class="col-md-6"><strong>E-mail:</strong> {{ $user->email }}</div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-context-gray d-flex justify-content-between align-items-center">
            <strong>История заявок</strong>
            <a href="{{ route('applications.create') }}" class="btn btn-sm btn-outline-primary">Подать заявку</a>
        </div>
        <div class="card-body">
            @if($applications->isEmpty())
                <p class="mb-0">У вас пока нет заявок. <a href="{{ route('applications.create') }}">Подать заявку на курс</a>.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>№</th>
                                <th>Курс</th>
                                <th>Дата начала</th>
                                <th>Время</th>
                                <th>Оплата</th>
                                <th>Статус</th>
                                <th>Комментарий</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($applications as $application)
                                <tr>
                                    <td>{{ $application->id }}</td>
                                    <td>
                                        <div>{{ $application->course->title }}</div>
                                        <small class="text-muted">{{ $application->course->category->name }}</small>
                                    </td>
                                    <td>{{ $application->desired_start_date->format('d.m.Y') }}</td>
                                    <td>{{ $application->preferred_time->label() }}</td>
                                    <td>{{ $application->payment_method->label() }}</td>
                                    <td>
                                        <span class="badge {{ $application->status->badgeClass() }}">
                                            {{ $application->status->label() }}
                                        </span>
                                    </td>
                                    <td>{{ $application->admin_comment ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="row g-4" id="review-form">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-context-gray">
                    <strong>Оставить отзыв о полученных услугах</strong>
                </div>
                <div class="card-body">
                    @if($errors->hasAny(['application_id', 'rating', 'comment']))
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->only(['application_id', 'rating', 'comment']) as $messages)
                                    @foreach((array) $messages as $message)
                                        <li>{{ $message }}</li>
                                    @endforeach
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($applications->isEmpty())
                        <p class="text-muted mb-0">Сначала подайте заявку на курс, чтобы оставить отзыв.</p>
                    @elseif($reviewableApplications->isEmpty())
                        <div class="alert alert-success mb-0">Вы уже оставили отзывы по всем своим заявкам.</div>
                    @else
                        <form method="POST" action="{{ route('reviews.store') }}" novalidate>
                            @csrf

                            <div class="mb-3">
                                <label for="application_id" class="form-label">Заявка / курс *</label>
                                <select id="application_id" name="application_id" class="form-select @error('application_id') is-invalid @enderror" required>
                                    @foreach($reviewableApplications as $application)
                                        <option value="{{ $application->id }}" @selected((int) old('application_id') === $application->id)>
                                            #{{ $application->id }} — {{ $application->course->title }} ({{ $application->status->label() }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('application_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="rating" class="form-label">Оценка *</label>
                                <select id="rating" name="rating" class="form-select @error('rating') is-invalid @enderror" required>
                                    <option value="5" @selected((int) old('rating', 5) === 5)>5 — Отлично</option>
                                    <option value="4" @selected((int) old('rating') === 4)>4 — Хорошо</option>
                                    <option value="3" @selected((int) old('rating') === 3)>3 — Удовлетворительно</option>
                                    <option value="2" @selected((int) old('rating') === 2)>2 — Плохо</option>
                                    <option value="1" @selected((int) old('rating') === 1)>1 — Очень плохо</option>
                                </select>
                                @error('rating')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="comment" class="form-label">Отзыв *</label>
                                <textarea id="comment"
                                          name="comment"
                                          rows="3"
                                          class="form-control @error('comment') is-invalid @enderror"
                                          placeholder="Ваш отзыв о курсе..."
                                          required>{{ old('comment') }}</textarea>
                                @error('comment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Отправить отзыв</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-context-gray">
                    <strong>Мои отзывы</strong>
                </div>
                <div class="card-body">
                    @forelse($reviews as $review)
                        <div class="border-bottom pb-2 mb-2">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $review->course->title }}</strong>
                                <span class="text-warning">{{ str_repeat('★', $review->rating) }}</span>
                            </div>
                            <p class="mb-1">{{ $review->comment }}</p>
                            <small class="text-muted">{{ $review->created_at->format('d.m.Y H:i') }}</small>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Отзывов пока нет.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
