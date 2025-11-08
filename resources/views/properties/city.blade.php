@extends('layout')

@section('content')
    <section class="py-12 bg-background">
        <div class="container mx-auto px-4">
            <!-- Заголовок и хлебные крошки -->
            <div class="mb-8">
                <nav class="flex mb-4" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2">
                        <li>
                            <a href="{{ route('home') }}" class="text-primary hover:text-primary-dark transition">
                                <i class="fas fa-home"></i>
                            </a>
                        </li>
                        <li>
                            <span class="text-gray-400 mx-2">/</span>
                        </li>
                        <li>
                            <span class="text-gray-600">Недвижимость в {{ $city }}</span>
                        </li>
                    </ol>
                </nav>

                <h1 class="text-4xl font-bold text-primary-dark mb-2">Недвижимость в городе {{ $city }}</h1>
                <p class="text-lg text-gray-600">
                    @if($properties->count() > 0)
                        Показано с {{ $properties->firstItem() }} по {{ $properties->lastItem() }} из {{ $properties->total() }} объектов
                    @else
                        Найдено объектов: 0
                    @endif
                </p>
            </div>

            @if($properties->count() > 0)
                <!-- Фильтры и сортировка -->
{{--                <div class="bg-white rounded-lg shadow-lg p-6 mb-8">--}}
{{--                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">--}}
{{--                        <div class="flex items-center space-x-4">--}}
{{--                            <span class="text-gray-700 font-medium">Сортировка:</span>--}}
{{--                            <select class="px-4 py-2 border border-gray-300 rounded-lg focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition">--}}
{{--                                <option value="newest">Сначала новые</option>--}}
{{--                                <option value="price_asc">Цена по возрастанию</option>--}}
{{--                                <option value="price_desc">Цена по убыванию</option>--}}
{{--                            </select>--}}
{{--                        </div>--}}

{{--                        <div class="flex items-center space-x-4">--}}
{{--                            <span class="text-gray-700 font-medium">Показать:</span>--}}
{{--                            <div class="flex space-x-2">--}}
{{--                                <button class="px-4 py-2 bg-primary text-white rounded-lg transition">Все</button>--}}
{{--                                <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">Квартиры</button>--}}
{{--                                <button class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">Дома</button>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}

                <!-- Сетка объектов недвижимости -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                    @foreach($properties as $property)
                        <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition transform hover:-translate-y-1">
                            <!-- Изображение -->
                            @if($property->images && count($property->images) > 0)
                                <div class="relative">
                                    <img src="{{ Storage::url($property->images[0]) }}"
                                         alt="{{ $property->title }}"
                                         class="w-full h-48 object-cover">
                                    <div class="absolute top-3 left-3">
                                <span class="bg-primary text-white px-3 py-1 rounded-full text-sm font-semibold">
                                    @switch($property->type)
                                        @case('apartment') Квартира @break
                                        @case('house') Дом @break
                                        @case('commercial') Коммерческая @break
                                        @case('land') Участок @break
                                    @endswitch
                                </span>
                                    </div>
                                </div>
                            @else
                                <div class="w-full h-48 bg-primary-light flex items-center justify-center">
                                    <i class="fas fa-home text-primary-dark text-4xl"></i>
                                </div>
                            @endif

                            <!-- Информация -->
                            <div class="p-6">
                                <h3 class="text-xl font-semibold text-primary-dark mb-2">{{ $property->title }}</h3>
                                <p class="text-gray-600 mb-4 line-clamp-2">{{ Str::limit($property->description, 100) }}</p>

                                <!-- Характеристики -->
                                <div class="grid grid-cols-2 gap-4 mb-4 text-sm text-gray-600">
                                    <div class="flex items-center">
                                        <i class="fas fa-ruler-combined mr-2 text-primary"></i>
                                        <span>{{ $property->area }} м²</span>
                                    </div>
                                    @if($property->rooms)
                                        <div class="flex items-center">
                                            <i class="fas fa-door-open mr-2 text-primary"></i>
                                            <span>{{ $property->rooms }} комн.</span>
                                        </div>
                                    @endif
                                    <div class="flex items-center">
                                        <i class="fas fa-map-marker-alt mr-2 text-primary"></i>
                                        <span class="truncate">{{ $property->address }}</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-calendar mr-2 text-primary"></i>
                                        <span>{{ $property->created_at->format('d.m.Y') }}</span>
                                    </div>
                                </div>

                                <!-- Цена и кнопка -->
                                <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                                    <div>
                                        <span class="text-2xl font-bold text-primary">{{ number_format($property->price, 0, ',', ' ') }} ₽</span>
                                        @if($property->area > 0)
                                            <p class="text-sm text-gray-500">{{ number_format($property->price / $property->area, 0, ',', ' ') }} ₽/м²</p>
                                        @endif
                                    </div>
                                    <a href="{{ route('property.show', $property->id) }}"
                                       class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg font-semibold transition flex items-center">
                                        Подробнее
                                        <i class="fas fa-arrow-right ml-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Пагинация -->
                @if($properties->hasPages())
                    <div class="flex justify-center mt-8">
                        <div class="flex items-center space-x-2">
                            <!-- Кнопка "Назад" -->
                            @if($properties->onFirstPage())
                                <span class="px-4 py-2 bg-gray-200 text-gray-400 rounded-lg cursor-not-allowed">
                            <i class="fas fa-chevron-left mr-2"></i>Назад
                        </span>
                            @else
                                <a href="{{ $properties->previousPageUrl() }}" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition flex items-center">
                                    <i class="fas fa-chevron-left mr-2"></i>Назад
                                </a>
                            @endif

                            <!-- Номера страниц -->
                            <div class="flex space-x-1">
                                @foreach($properties->getUrlRange(1, $properties->lastPage()) as $page => $url)
                                    @if($page == $properties->currentPage())
                                        <span class="px-4 py-2 bg-primary-dark text-white rounded-lg">{{ $page }}</span>
                                    @else
                                        <a href="{{ $url }}" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition">{{ $page }}</a>
                                    @endif
                                @endforeach
                            </div>

                            <!-- Кнопка "Вперед" -->
                            @if($properties->hasMorePages())
                                <a href="{{ $properties->nextPageUrl() }}" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition flex items-center">
                                    Вперед<i class="fas fa-chevron-right ml-2"></i>
                                </a>
                            @else
                                <span class="px-4 py-2 bg-gray-200 text-gray-400 rounded-lg cursor-not-allowed">
                            Вперед<i class="fas fa-chevron-right ml-2"></i>
                        </span>
                            @endif
                        </div>
                    </div>
                @endif

            @else
                <!-- Сообщение об отсутствии недвижимости -->
                <div class="text-center py-16">
                    <div class="bg-white rounded-lg shadow-lg p-12 max-w-2xl mx-auto">
                        <i class="fas fa-home text-6xl text-gray-400 mb-6"></i>
                        <h2 class="text-2xl font-bold text-primary-dark mb-4">В городе {{ $city }} пока нет доступной недвижимости</h2>
                        <p class="text-gray-600 mb-6">
                            Но мы активно работаем над пополнением базы объектов. Оставьте заявку, и мы подберем для вас подходящие варианты среди новинок.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <button onclick="openModal()"
                                    class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-semibold transition">
                                Получить консультацию
                            </button>
                            <a href="{{ route('home') }}"
                               class="bg-primary-light hover:bg-primary text-primary-dark px-6 py-3 rounded-lg font-semibold transition text-center">
                                На главную
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Дополнительная информация -->
            @if($properties->count() > 0)
                <div class="bg-primary-dark text-white rounded-lg p-8 mt-12">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="text-center">
                            <div class="bg-primary-light rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-search text-primary-dark text-2xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold mb-2">Не нашли подходящий вариант?</h3>
                            <p class="text-primary-lighter">Мы можем подобрать объект по вашим индивидуальным критериям</p>
                        </div>

                        <div class="text-center">
                            <div class="bg-primary-light rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-calculator text-primary-dark text-2xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold mb-2">Рассчитайте ипотеку</h3>
                            <p class="text-primary-lighter">Поможем подобрать выгодную ипотечную программу</p>
                        </div>

                        <div class="text-center">
                            <div class="bg-primary-light rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-handshake text-primary-dark text-2xl"></i>
                            </div>
                            <h3 class="text-xl font-semibold mb-2">Сопровождение сделки</h3>
                            <p class="text-primary-lighter">Полное юридическое сопровождение от осмотра до регистрации</p>
                        </div>
                    </div>

                    <div class="text-center mt-8">
                        <button onclick="openModal()"
                                class="bg-primary-light hover:bg-primary-lighter text-primary-dark px-8 py-4 rounded-lg font-semibold text-lg transition transform hover:scale-105">
                            <i class="fas fa-phone mr-2"></i>Бесплатная консультация
                        </button>
                    </div>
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
                <input type="hidden" name="city" value="{{ $city }}">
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
                        <label class="block text-primary-dark font-semibold mb-2">Интересующий тип недвижимости</label>
                        <select name="property_type"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition">
                            <option value="any">Любой</option>
                            <option value="apartment">Квартира</option>
                            <option value="house">Дом</option>
                            <option value="commercial">Коммерческая</option>
                            <option value="land">Земельный участок</option>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/imask/6.4.3/imask.min.js"></script>
    <script>
        // Маска для телефона
        document.addEventListener('DOMContentLoaded', function() {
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

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endsection