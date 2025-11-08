<!DOCTYPE html>
<html lang="ru" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ИП Омаровы - Надежные сделки с недвижимостью</title>

    <!-- TailwindCSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- Swiper CSS для слайдера -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
</head>
<body class="min-h-screen flex flex-col bg-background">
<!-- Навигация -->
<nav class="bg-primary-dark text-white shadow-lg sticky top-0 z-40">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <a href="{{ url('/') }}" class="text-xl font-bold hover:text-primary-lighter transition">
                ИП Омаровы
            </a>

            <div class="flex items-center space-x-6">
                <!-- Навигация для всех пользователей -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('home') }}#services"
                       class="hover:text-primary-lighter transition font-medium">
                        Услуги
                    </a>
                    <a href="{{ route('home') }}#featured-properties"
                       class="hover:text-primary-lighter transition font-medium">
                        Объекты
                    </a>
                    <a href="{{ route('home') }}#cities"
                       class="hover:text-primary-lighter transition font-medium">
                        Города
                    </a>
                    <a href="{{ route('home') }}#reviews"
                       class="hover:text-primary-lighter transition font-medium">
                        Отзывы
                    </a>
                </div>

                @auth
                    <!-- Для авторизованного пользователя -->
                    <a href="{{ route('admin.dashboard') }}"
                       class="bg-primary-light hover:bg-primary-lighter text-primary-dark px-4 py-2 rounded-lg font-semibold transition flex items-center">
                        <i class="fas fa-cog mr-2"></i>Панель управления
                    </a>

                    <div class="relative group">
                        <button class="flex items-center space-x-2 hover:text-primary-lighter">
                            <i class="fas fa-user-circle"></i>
                            <span>{{ Auth::user()->name }}</span>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white text-primary-dark rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 hover:bg-gray-100 rounded-lg">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Выйти
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Для неавторизованного пользователя -->
                    <button onclick="openModal()"
                            class="bg-primary-light hover:bg-primary-lighter text-primary-dark px-4 py-2 rounded-lg font-semibold transition">
                        Бесплатная консультация
                    </button>
                @endauth

                <!-- Мобильное меню -->
                <div class="md:hidden">
                    <button id="mobileMenuButton" class="text-white hover:text-primary-lighter">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Мобильное меню -->
        <div id="mobileMenu" class="md:hidden hidden pb-4 border-t border-primary-light pt-4">
            <div class="flex flex-col space-y-4">
                <a href="{{ route('home') }}#services"
                   class="hover:text-primary-lighter transition font-medium py-2">
                    Услуги
                </a>
                <a href="{{ route('home') }}#featured-properties"
                   class="hover:text-primary-lighter transition font-medium py-2">
                    Объекты
                </a>
                <a href="{{ route('home') }}#cities"
                   class="hover:text-primary-lighter transition font-medium py-2">
                    Города
                </a>
                <a href="{{ route('home') }}#reviews"
                   class="hover:text-primary-lighter transition font-medium py-2">
                    Отзывы
                </a>
                @guest
                    <button onclick="openModal()"
                            class="bg-primary-light hover:bg-primary-lighter text-primary-dark px-4 py-2 rounded-lg font-semibold transition text-left">
                        Бесплатная консультация
                    </button>
                @endguest
            </div>
        </div>
    </div>
</nav>

<!-- Основной контент -->
<main class="flex-grow">
    @yield('content')
</main>

<!-- Футер -->
<footer class="bg-primary-dark text-white py-8 mt-auto">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="text-lg font-semibold mb-4">Контакты</h3>
                <div class="space-y-2">
                    <p class="flex items-center">
                        <i class="fas fa-phone mr-3 text-primary-light"></i>
                        +7 (999) 469-74-66
                    </p>
                    <p class="flex items-center">
                        <i class="fas fa-phone mr-3 text-primary-light"></i>
                        +7 (962) 926-61-78
                    </p>
                    <p class="flex items-center">
                        <i class="fas fa-envelope mr-3 text-primary-light"></i>
                        smyknata@icloud.com
                    </p>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-semibold mb-4">Города работы</h3>
                <div class="grid grid-cols-2 gap-2">
                    @foreach(['Москва', 'Санкт-Петербург', 'Новосибирск', 'Краснодар', 'Казань'] as $city)
                        <a href="{{ route('properties.city', $city) }}" class="hover:text-primary-lighter transition">
                            {{ $city }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div>
                <h3 class="text-lg font-semibold mb-4">Информация</h3>
                <a href="{{ route('privacy') }}" class="block hover:text-primary-lighter transition mb-2">
                    Политика конфиденциальности
                </a>
                <p class="text-sm text-gray-300">
                    © 2025 ИП Омаровы. Все права защищены.
                </p>
            </div>
        </div>
    </div>
</footer>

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

<!-- Скрипты -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/imask/6.4.3/imask.min.js"></script>

@yield('scripts')
</body>
</html>
<!-- Модальные окна успеха -->
@include('partials.success-modals')