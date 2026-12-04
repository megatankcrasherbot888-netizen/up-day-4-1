@extends('layouts.app')

@section('title', 'Учусь.РФ — Запись на онлайн-курсы')

@section('content')
    <div class="card mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h1 class="mb-3">Учусь.РФ — запись на онлайн-курсы</h1>
                    <p class="mb-4">
                        Организация дистанционного обучения на курсах повышения квалификации, курсах переподготовки и курсах по охране труда.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('applications.create') }}" class="btn btn-primary">Подать заявку на курс</a>
                        <a href="#courses" class="btn btn-outline-primary">Выбрать курс</a>
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-outline-secondary">Регистрация</a>
                        @endguest
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <img src="{{ asset('images/hero.png') }}" alt="Учусь.РФ" class="img-fluid rounded border" style="max-height: 260px;">
                </div>
            </div>
        </div>
    </div>

    <!-- Простой слайдер Bootstrap -->
    <div id="portalCarousel" class="carousel slide mb-4 border rounded overflow-hidden" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('images/course-qualification-1.jpg') }}" class="d-block w-100" alt="Курсы повышения квалификации">
                <div class="carousel-caption bg-dark bg-opacity-75 rounded p-2 d-none d-md-block">
                    <h3>Курсы повышения квалификации</h3>
                    <p class="mb-0"><small>Актуальные программы дистанционного обучения для специалистов.</small></p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/course-retraining-1.jpg') }}" class="d-block w-100" alt="Курсы переподготовки">
                <div class="carousel-caption bg-dark bg-opacity-75 rounded p-2 d-none d-md-block">
                    <h3>Курсы переподготовки</h3>
                    <p class="mb-0"><small>Освоение новой профессии в удобном онлайн-формате.</small></p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/diploma-process.webp') }}" class="d-block w-100" alt="Курсы по охране труда">
                <div class="carousel-caption bg-dark bg-opacity-75 rounded p-2 d-none d-md-block">
                    <h3>Курсы по охране труда</h3>
                    <p class="mb-0"><small>Обязательное обучение для руководителей и работников организаций.</small></p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#portalCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Назад</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#portalCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Вперед</span>
        </button>
    </div>

    <!-- Каталог курсов -->
    <section id="courses" class="mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h2 class="mb-0">Каталог курсов</h2>
            <div class="btn-group flex-wrap" role="group" aria-label="Фильтр по виду курса">
                <a href="{{ route('home') }}#courses"
                   class="btn btn-sm {{ $selectedCategorySlug === '' ? 'btn-primary' : 'btn-outline-primary' }}">
                    Все
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('home', ['category' => $category->slug]) }}#courses"
                       class="btn btn-sm {{ $selectedCategorySlug === $category->slug ? 'btn-primary' : 'btn-outline-primary' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
            @forelse($courses as $course)
                <div class="col">
                    <div class="card h-100">
                        @if($course->image_path)
                            <img src="{{ asset($course->image_path) }}" class="card-img-top course-img" alt="{{ $course->title }}">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-context-gray text-dark align-self-start mb-2">{{ $course->category->name }}</span>
                            <h3 class="card-title">{{ $course->title }}</h3>
                            <p class="card-text flex-grow-1">{{ $course->description }}</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <small class="text-muted">Длительность: {{ $course->duration_hours }} ч.</small>
                                <strong class="text-primary">{{ number_format((float) $course->price, 0, ',', ' ') }} &#8381;</strong>
                            </div>
                            <a href="{{ route('applications.create', ['course_id' => $course->id]) }}" class="btn btn-primary w-100">
                                Записаться на курс
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">Курсы по выбранному направлению не найдены.</div>
                </div>
            @endforelse
        </div>
    </section>

    <!-- Отзывы -->
    <section class="mb-3">
        <h2 class="mb-3">Отзывы слушателей</h2>
        <div class="row row-cols-1 row-cols-md-2 g-3">
            @forelse($reviews as $review)
                <div class="col">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <strong>{{ $review->user->full_name }}</strong>
                                <span class="text-warning">{{ str_repeat('★', $review->rating) }}</span>
                            </div>
                            <div class="mb-2"><small class="text-muted">{{ $review->course->title }}</small></div>
                            <p class="mb-0">{{ $review->comment }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-muted">Отзывов пока нет.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
