@extends('layout')

@section('content')
    <!-- Герой секция -->
    <section class="relative bg-gradient-to-r from-primary-dark to-primary text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">ИП Омаровы</h1>
            <p class="text-xl md:text-2xl font-semibold mb-8">
                <strong class="bg-primary-light text-primary-dark px-4 py-2 rounded-lg">Надежные сделки с недвижимостью без рисков и переплат</strong>
            </p>
            <p class="text-lg mb-8">Работаем для тех кто ценит свое время</p>
            <button class="bg-primary-light hover:bg-primary-lighter text-primary-dark font-bold py-4 px-8 rounded-lg text-lg transition transform hover:scale-105"
                    data-bs-toggle="modal" data-bs-target="#consultationModal">
                Бесплатная консультация
            </button>
        </div>
    </section>

    <!-- О нас -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-primary-dark mb-6">О нас</h2>
                    <div class="space-y-4 text-gray-700">
                        <p class="flex items-center text-lg">
                            <i class="fas fa-check-circle text-primary-light mr-3 text-xl"></i>
                            Мы знаем все о рынке недвижимости
                        </p>
                        <p class="flex items-center text-lg">
                            <i class="fas fa-check-circle text-primary-light mr-3 text-xl"></i>
                            Более 5 лет помогаем обрести людям свое жилье
                        </p>
                        <p class="flex items-center text-lg">
                            <i class="fas fa-check-circle text-primary-light mr-3 text-xl"></i>
                            Своя команда брокеров и юристов
                        </p>
                    </div>
                </div>
                <div class="flex justify-center">
                    <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80"
                         alt="Риелторское агентство"
                         class="rounded-lg shadow-xl w-full max-w-md">
                </div>
            </div>
        </div>
    </section>

    <!-- Услуги -->
    <section class="py-16 bg-background">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-primary-dark text-center mb-12">Наши услуги</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
                    <div class="bg-primary-light rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-file-contract text-primary-dark text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary-dark mb-3">Одобрение ипотеки</h3>
                    <p class="text-gray-600">Помощь в получении ипотечного кредита на лучших условиях</p>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
                    <div class="bg-primary-light rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-home text-primary-dark text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary-dark mb-3">Подбор недвижимости</h3>
                    <p class="text-gray-600">Найдем идеальный вариант по вашим критериям и бюджету</p>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
                    <div class="bg-primary-light rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-handshake text-primary-dark text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary-dark mb-3">Сопровождение сделки</h3>
                    <p class="text-gray-600">Полное юридическое сопровождение от осмотра до регистрации</p>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
                    <div class="bg-primary-light rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-comments text-primary-dark text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary-dark mb-3">Консультации</h3>
                    <p class="text-gray-600">Профессиональные консультации по всем вопросам недвижимости</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Популярные объекты -->
    @if($featuredProperties->count() > 0)
        <section class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold text-primary-dark text-center mb-12">Популярные объекты</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($featuredProperties as $property)
                        <div class="bg-background rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                            @if($property->images && count($property->images) > 0)
                                <img src="{{ Storage::url($property->images[0]) }}"
                                     alt="{{ $property->title }}"
                                     class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-primary-light flex items-center justify-center">
                                    <i class="fas fa-home text-primary-dark text-4xl"></i>
                                </div>
                            @endif
                            <div class="p-6">
                                <h3 class="text-xl font-semibold text-primary-dark mb-2">{{ $property->title }}</h3>
                                <p class="text-gray-600 mb-4">{{ Str::limit($property->description, 100) }}</p>
                                <div class="flex justify-between items-center">
                                    <span class="text-2xl font-bold text-primary">{{ number_format($property->price, 0, ',', ' ') }} ₽</span>
                                    <a href="{{ route('property.show', $property->id) }}" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg transition">
                                        Подробнее
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Города -->
    <section class="py-16 bg-background">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-primary-dark text-center mb-12">Мы работаем в крупных городах России</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 text-center">
                @foreach($cities as $city)
                    <a href="{{ route('properties.city', $city) }}"
                       class="bg-white hover:bg-primary-light text-primary-dark hover:text-primary-dark font-semibold py-4 px-6 rounded-lg shadow hover:shadow-xl transition transform hover:scale-105">
                        {{ $city }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Отзывы -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-12">
                <h2 class="text-3xl font-bold text-primary-dark">Отзывы наших клиентов</h2>
                <a href="#all-reviews" class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-semibold transition">
                    Все отзывы
                </a>
            </div>

            <!-- Слайдер отзывов -->
            <div class="swiper reviews-swiper mb-12">
                <div class="swiper-wrapper">
                    @foreach($reviews as $review)
                        <div class="swiper-slide">
                            <div class="bg-background rounded-lg p-6 h-full">
                                <div class="flex items-center mb-4">
                                    <div class="w-12 h-12 bg-primary-light rounded-full flex items-center justify-center mr-4">
                                        <i class="fas fa-user text-primary-dark text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-primary-dark">{{ $review->author_name }}</h4>
                                        <div class="flex text-yellow-400">
                                            @for($i = 0; $i < $review->rating; $i++)
                                                <i class="fas fa-star"></i>
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                                <p class="text-gray-700 italic">"{{ $review->content }}"</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next text-primary"></div>
                <div class="swiper-button-prev text-primary"></div>
            </div>

            <!-- Форма добавления отзыва -->
            <div id="all-reviews" class="bg-background rounded-lg p-8">
                <h3 class="text-2xl font-bold text-primary-dark mb-6 text-center">Оставить отзыв</h3>
                <form action="{{ route('reviews.store') }}" method="POST" class="max-w-2xl mx-auto">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-primary-dark font-semibold mb-2">Ваше имя</label>
                            <input type="text" name="author_name" required
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition">
                        </div>
                        <div>
                            <label class="block text-primary-dark font-semibold mb-2">Оценка</label>
                            <select name="rating" required
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition">
                                <option value="">Выберите оценку</option>
                                <option value="5">Отлично ⭐⭐⭐⭐⭐</option>
                                <option value="4">Хорошо ⭐⭐⭐⭐</option>
                                <option value="3">Удовлетворительно ⭐⭐⭐</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-6">
                        <label class="block text-primary-dark font-semibold mb-2">Ваш отзыв</label>
                        <textarea name="content" rows="4" required
                                  class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition"
                                  placeholder="Поделитесь вашим опытом сотрудничества..."></textarea>
                    </div>
                    <button type="submit"
                            class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 px-6 rounded-lg transition transform hover:scale-105">
                        Отправить отзыв
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Модальное окно консультации -->
    <div id="consultationModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
        <div class="bg-white rounded-lg max-w-md w-full p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-primary-dark">Бесплатная консультация</h3>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form action="{{ route('consultations.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-primary-dark font-semibold mb-2">Как к вам обращаться?</label>
                        <input type="text" name="name" required
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition">
                    </div>
                    <div>
                        <label class="block text-primary-dark font-semibold mb-2">Номер телефона для связи</label>
                        <input type="tel" name="phone" id="phoneInput" required
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition"
                               placeholder="+7 (___) ___-__-__">
                    </div>
                    <div>
                        <label class="block text-primary-dark font-semibold mb-2">Город в котором ищете недвижимость</label>
                        <select name="city" required
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition">
                            <option value="">Выберите город</option>
                            <option value="Москва">Москва</option>
                            <option value="Санкт-Петербург">Санкт-Петербург</option>
                            <option value="Новосибирск">Новосибирск</option>
                            <option value="Краснодар">Краснодар</option>
                            <option value="Казань">Казань</option>
                        </select>
                    </div>
                </div>
                <button type="submit"
                        class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 px-6 rounded-lg mt-6 transition transform hover:scale-105">
                    Отправить заявку
                </button>
                <p class="text-sm text-gray-600 mt-4 text-center">
                    Нажимая кнопку, вы соглашаетесь с
                    <a href="{{ route('privacy') }}" class="text-primary hover:underline">политикой конфиденциальности</a>
                </p>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Инициализация слайдера отзывов
        document.addEventListener('DOMContentLoaded', function() {
            const swiper = new Swiper('.reviews-swiper', {
                slidesPerView: 1,
                spaceBetween: 30,
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                breakpoints: {
                    640: {
                        slidesPerView: 1,
                    },
                    768: {
                        slidesPerView: 2,
                    },
                    1024: {
                        slidesPerView: 3,
                    },
                },
            });

            // Маска для телефона
            const phoneInput = document.getElementById('phoneInput');
            const phoneMask = IMask(phoneInput, {
                mask: '+{7} (000) 000-00-00',
                lazy: false
            });

            // Функции для модального окна
            window.openModal = function() {
                document.getElementById('consultationModal').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            window.closeModal = function() {
                document.getElementById('consultationModal').classList.add('hidden');
                document.body.style.overflow = 'auto';
            }

            // Обработчики для кнопок открытия/закрытия модалки
            document.querySelectorAll('[data-bs-toggle="modal"][data-bs-target="#consultationModal"]').forEach(button => {
                button.addEventListener('click', openModal);
            });

            // Закрытие модалки при клике вне ее области
            document.getElementById('consultationModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal();
                }
            });
        });
    </script>

    <style>
        .swiper-button-next, .swiper-button-prev {
            color: #379683;
        }
        .swiper-pagination-bullet-active {
            background: #379683;
        }
    </style>
@endsection