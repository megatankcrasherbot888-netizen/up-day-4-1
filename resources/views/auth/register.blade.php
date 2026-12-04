@extends('layouts.app')

@section('title', 'Регистрация — Учусь.РФ')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h1 class="h2 mb-0">Регистрация нового пользователя</h1>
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

                    <form method="POST" action="{{ route('register.store') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="full_name" class="form-label">ФИО *</label>
                            <input type="text"
                                   id="full_name"
                                   name="full_name"
                                   value="{{ old('full_name') }}"
                                   class="form-control @error('full_name') is-invalid @enderror"
                                   placeholder="Иванов Иван Иванович"
                                   required
                                   autofocus>
                            @error('full_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="login" class="form-label">Логин *</label>
                            <input type="text"
                                   id="login"
                                   name="login"
                                   value="{{ old('login') }}"
                                   class="form-control @error('login') is-invalid @enderror"
                                   placeholder="student26"
                                   required>
                            <div class="form-text">Уникальный, латинские буквы и цифры, минимум 6 символов.</div>
                            @error('login')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Контактный номер телефона *</label>
                            <input type="tel"
                                   id="phone"
                                   name="phone"
                                   value="{{ old('phone') }}"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   placeholder="+7(999)123-45-67"
                                   required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail *</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="ivanov@example.ru"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Пароль *</label>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Минимум 8 символов"
                                   required>
                            <div class="form-text">Длина пароля — 8 символов и более.</div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">Зарегистрироваться</button>

                        <div class="text-center">
                            <a href="{{ route('login') }}">Уже зарегистрированы? Войти</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
