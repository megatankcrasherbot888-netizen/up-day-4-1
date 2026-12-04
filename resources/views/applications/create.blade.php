@extends('layouts.app')

@section('title', 'Оформление заявки — Учусь.РФ')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-7">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h1 class="h2 mb-0">Оформление заявки на курс</h1>
                    <a href="{{ route('cabinet') }}" class="btn btn-light btn-sm text-primary">В кабинет</a>
                </div>

                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('applications.store') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="course_id" class="form-label">Выберите курс *</label>
                            <select id="course_id" name="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                                <option value="">— Выберите курс —</option>
                                @foreach($categories as $category)
                                    <optgroup label="{{ $category->name }}">
                                        @foreach($category->courses as $course)
                                            <option value="{{ $course->id }}" @selected((int) old('course_id', $selectedCourseId) === $course->id)>
                                                {{ $course->title }} ({{ $course->duration_hours }} ч. — {{ number_format((float) $course->price, 0, ',', ' ') }} &#8381;)
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('course_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="desired_start_date" class="form-label">Дата начала обучения *</label>
                                <input type="date"
                                       id="desired_start_date"
                                       name="desired_start_date"
                                       value="{{ old('desired_start_date', now()->addDays(3)->toDateString()) }}"
                                       min="{{ now()->toDateString() }}"
                                       class="form-control @error('desired_start_date') is-invalid @enderror"
                                       required>
                                @error('desired_start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="preferred_time" class="form-label">Время старта занятий *</label>
                                <select id="preferred_time" name="preferred_time" class="form-select @error('preferred_time') is-invalid @enderror" required>
                                    @foreach($preferredTimes as $time)
                                        <option value="{{ $time->value }}" @selected(old('preferred_time', \App\Enums\PreferredTime::Flexible->value) === $time->value)>
                                            {{ $time->label() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('preferred_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label d-block">Способ оплаты *</label>
                            @foreach($paymentMethods as $method)
                                <div class="form-check">
                                    <input class="form-check-input @error('payment_method') is-invalid @enderror"
                                           type="radio"
                                           name="payment_method"
                                           id="pay_{{ $method->value }}"
                                           value="{{ $method->value }}"
                                           @checked(old('payment_method', \App\Enums\PaymentMethod::Card->value) === $method->value)
                                           required>
                                    <label class="form-check-label" for="pay_{{ $method->value }}">
                                        {{ $method->label() }}
                                    </label>
                                </div>
                            @endforeach
                            @error('payment_method')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Отправить заявку</button>
                            <a href="{{ route('cabinet') }}" class="btn btn-secondary">Отмена</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
