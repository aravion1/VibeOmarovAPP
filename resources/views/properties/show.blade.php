@extends('layout')

@section('content')
    <section class="py-12 bg-background">
        <div class="container mx-auto px-4">
            @if($property)
                <!-- Хлебные крошки -->
                <nav class="flex mb-6" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 text-sm">
                        <li>
                            <a href="{{ route('home') }}" class="text-primary hover:text-primary-dark transition">Главная</a>
                        </li>
                        <li><span class="text-gray-400 mx-2">/</span></li>
                        <li>
                            <a href="{{ route('properties.city', $property->city) }}" class="text-primary hover:text-primary-dark transition">{{ $property->city }}</a>
                        </li>
                        <li><span class="text-gray-400 mx-2">/</span></li>
                        <li class="text-gray-600 truncate">{{ Str::limit($property->title, 30) }}</li>
                    </ol>
                </nav>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Основной контент -->
                    <div class="lg:col-span-2">
                        <!-- Изображения -->
                        @if($property->images && count($property->images) > 0)
                            <div class="mb-6">
                                <div class="swiper property-swiper mb-4">
                                    <div class="swiper-wrapper">
                                        @foreach($property->images as $image)
                                            <div class="swiper-slide">
                                                <img src="{{ Storage::url($image) }}"
                                                     alt="{{ $property->title }}"
                                                     class="w-full h-96 object-cover rounded-lg">
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="swiper-pagination"></div>
                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>
                                </div>

                                <!-- Миниатюры -->
                                <div class="grid grid-cols-4 gap-2">
                                    @foreach($property->images as $key => $image)
                                        <img src="{{ Storage::url($image) }}"
                                             alt="{{ $property->title }} - изображение {{ $key + 1 }}"
                                             class="w-full h-20 object-cover rounded cursor-pointer border-2 border-transparent hover:border-primary transition"
                                             onclick="swiper.slideTo({{ $key }})">
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="w-full h-96 bg-primary-light rounded-lg flex items-center justify-center mb-6">
                                <i class="fas fa-home text-primary-dark text-6xl"></i>
                            </div>
                        @endif

                        <!-- Описание -->
                        <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                            <h1 class="text-3xl font-bold text-primary-dark mb-4">{{ $property->title }}</h1>
                            <div class="prose max-w-none text-gray-700">
                                <p class="text-lg leading-relaxed">{{ $property->description }}</p>
                            </div>
                        </div>

                        <!-- Характеристики -->
                        <div class="bg-white rounded-lg shadow-lg p-6">
                            <h2 class="text-2xl font-bold text-primary-dark mb-6">Характеристики объекта</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-4">
                                    <div class="flex justify-between border-b border-gray-200 pb-2">
                                        <span class="text-gray-600">Тип недвижимости:</span>
                                        <span class="font-semibold text-primary-dark">
                                        @switch($property->type)
                                                @case('apartment') Квартира @break
                                                @case('house') Дом @break
                                                @case('commercial') Коммерческая @break
                                                @case('land') Земельный участок @break
                                            @endswitch
                                    </span>
                                    </div>
                                    <div class="flex justify-between border-b border-gray-200 pb-2">
                                        <span class="text-gray-600">Площадь:</span>
                                        <span class="font-semibold text-primary-dark">{{ $property->area }} м²</span>
                                    </div>
                                    @if($property->rooms)
                                        <div class="flex justify-between border-b border-gray-200 pb-2">
                                            <span class="text-gray-600">Количество комнат:</span>
                                            <span class="font-semibold text-primary-dark">{{ $property->rooms }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="space-y-4">
                                    <div class="flex justify-between border-b border-gray-200 pb-2">
                                        <span class="text-gray-600">Город:</span>
                                        <span class="font-semibold text-primary-dark">{{ $property->city }}</span>
                                    </div>
                                    <div class="flex justify-between border-b border-gray-200 pb-2">
                                        <span class="text-gray-600">Адрес:</span>
                                        <span class="font-semibold text-primary-dark text-right">{{ $property->address }}</span>
                                    </div>
                                    <div class="flex justify-between border-b border-gray-200 pb-2">
                                        <span class="text-gray-600">Дата публикации:</span>
                                        <span class="font-semibold text-primary-dark">{{ $property->created_at->format('d.m.Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Сайдбар -->
                    <div class="lg:col-span-1">
                        <div class="sticky top-6 space-y-6">
                            <!-- Карточка цены -->
                            <div class="bg-white rounded-lg shadow-lg p-6">
                                <div class="text-center mb-6">
                                    <span class="text-3xl font-bold text-primary">{{ number_format($property->price, 0, ',', ' ') }} ₽</span>
                                    @if($property->area > 0)
                                        <p class="text-sm text-gray-600 mt-1">{{ number_format($property->price / $property->area, 0, ',', ' ') }} ₽/м²</p>
                                    @endif
                                </div>

                                <button onclick="openModal()"
                                        class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 px-6 rounded-lg transition transform hover:scale-105 mb-4">
                                    <i class="fas fa-phone mr-2"></i>Записаться на просмотр
                                </button>

{{--                                <button class="w-full bg-primary-light hover:bg-primary text-primary-dark font-bold py-4 px-6 rounded-lg transition">--}}
{{--                                    <i class="fas fa-heart mr-2"></i>Добавить в избранное--}}
{{--                                </button>--}}
                            </div>

                            <!-- Контактная информация -->
                            <div class="bg-primary-dark text-white rounded-lg p-6">
                                <h3 class="text-xl font-semibold mb-4">Контактная информация</h3>
                                <div class="space-y-3">
                                    <div class="flex items-center">
                                        <i class="fas fa-phone text-primary-light mr-3"></i>
                                        <span>+7 (999) 469-74-66</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-phone text-primary-light mr-3"></i>
                                        <span>+7 (962) 926-61-78</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-envelope text-primary-light mr-3"></i>
                                        <span>smyknata@icloud.com</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-clock text-primary-light mr-3"></i>
                                        <span>Ежедневно 9:00-21:00 (Время указано МСК)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-16">
                    <i class="fas fa-home text-6xl text-gray-400 mb-6"></i>
                    <h1 class="text-3xl font-bold text-primary-dark mb-4">Объект недвижимости не найден</h1>
                    <p class="text-gray-600 mb-6">Запрошенный объект не существует или был удален.</p>
                    <a href="{{ route('home') }}" class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-semibold transition">
                        Вернуться на главную
                    </a>
                </div>
            @endif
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/imask/6.4.3/imask.min.js"></script>
    <script>
        // Инициализация слайдера
        document.addEventListener('DOMContentLoaded', function() {
            const swiper = new Swiper('.property-swiper', {
                slidesPerView: 1,
                spaceBetween: 10,
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
            });

            // Маска для телефона
            const phoneInput = document.getElementById('phoneInput');
            if (phoneInput) {
                const phoneMask = IMask(phoneInput, {
                    mask: '+{7} (000) 000-00-00',
                    lazy: false
                });
            }

            // Функции для модального окна
            window.openModal = function() {
                document.getElementById('consultationModal').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            window.closeModal = function() {
                document.getElementById('consultationModal').classList.add('hidden');
                document.body.style.overflow = 'auto';
            }

            // Закрытие модалки при клике вне ее области
            document.getElementById('consultationModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal();
                }
            });
        });
    </script>
@endsection