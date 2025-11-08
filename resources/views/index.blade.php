@extends('layout')

@section('content')
    <!-- Герой секция -->
    <section class="bg-primary-green text-white py-5">
        <div class="container">
            <h1 class="display-4">ИП Омаровы</h1>
            <p class="lead"><strong>Надежные сделки с недвижимостью без рисков и переплат</strong></p>
            <p>Работаем для тех кто ценит свое время</p>
            <button class="btn btn-light btn-lg mt-3" data-bs-toggle="modal" data-bs-target="#consultationModal">
                Бесплатная консультация
            </button>
        </div>
    </section>

    <!-- О нас -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h2 class="text-primary-green">О нас</h2>
                    <p>Мы знаем все о рынке недвижимости</p>
                    <p>Более 5 лет помогаем обрести людям свое жилье</p>
                    <p>Своя команда брокеров и юристов</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Услуги -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center text-primary-green mb-5">Наши услуги</h2>
            <div class="row">
                <div class="col-md-3 text-center">
                    <i class="fas fa-file-contract fa-3x text-primary-green mb-3"></i>
                    <h5>Одобрение ипотеки</h5>
                </div>
                <div class="col-md-3 text-center">
                    <i class="fas fa-home fa-3x text-primary-green mb-3"></i>
                    <h5>Подбор недвижимости</h5>
                </div>
                <div class="col-md-3 text-center">
                    <i class="fas fa-handshake fa-3x text-primary-green mb-3"></i>
                    <h5>Сопровождение сделки</h5>
                </div>
                <div class="col-md-3 text-center">
                    <i class="fas fa-comments fa-3x text-primary-green mb-3"></i>
                    <h5>Консультации</h5>
                </div>
            </div>
        </div>
    </section>

    <!-- Города -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center text-primary-green mb-5">Мы работаем в крупных городах России</h2>
            <div class="row text-center">
                @foreach(['Москва', 'Санкт-Петербург', 'Новосибирск', 'Краснодар', 'Казань'] as $city)
                    <div class="col">
                        <a href="{{ route('properties.city', $city) }}" class="btn btn-outline-primary-green btn-lg mb-2">
                            {{ $city }}
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Отзывы -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center text-primary-green mb-5">Отзывы наших клиентов</h2>

            <!-- Форма добавления отзыва -->
            <div class="row mb-5">
                <div class="col-md-8 mx-auto">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Оставить отзыв</h5>
                            <form action="{{ route('reviews.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <input type="text" class="form-control" name="author_name" placeholder="Ваше имя" required>
                                </div>
                                <div class="mb-3">
                                    <textarea class="form-control" name="content" rows="3" placeholder="Ваш отзыв" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <select class="form-control" name="rating" required>
                                        <option value="">Оцените нас</option>
                                        <option value="5">Отлично</option>
                                        <option value="4">Хорошо</option>
                                        <option value="3">Удовлетворительно</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary-green">Отправить отзыв</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Список отзывов -->
            <div class="row">
                @foreach($reviews as $review)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">{{ $review->author_name }}</h5>
                                <div class="text-warning mb-2">
                                    @for($i = 0; $i < $review->rating; $i++)
                                        <i class="fas fa-star"></i>
                                    @endfor
                                </div>
                                <p class="card-text">{{ $review->content }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Модальное окно консультации -->
    <div class="modal fade" id="consultationModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Бесплатная консультация</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('consultations.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Как к вам обращаться?</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Номер телефона для связи</label>
                            <input type="tel" class="form-control" name="phone" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Город в котором ищете недвижимость</label>
                            <select class="form-control" name="city" required>
                                <option value="">Выберите город</option>
                                <option value="Москва">Москва</option>
                                <option value="Санкт-Петербург">Санкт-Петербург</option>
                                <option value="Новосибирск">Новосибирск</option>
                                <option value="Краснодар">Краснодар</option>
                                <option value="Казань">Казань</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary-green w-100">Отправить заявку</button>
                        <p class="small text-muted mt-2">
                            Нажимая кнопку, вы соглашаетесь с
                            <a href="{{ route('privacy') }}">политикой конфиденциальности</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection