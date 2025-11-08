@extends('layout')

@section('content')
    <div class="min-h-screen bg-background">
        <div class="flex">
            <!-- Sidebar -->
            @include('admin.partials.sidebar')

            <!-- Main content -->
            <main class="flex-1 p-8">
                <div class="mb-8">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-3xl font-bold text-primary-dark">Редактировать объект недвижимости</h1>
                            <p class="text-gray-600">Изменение данных объекта: {{ $property->title }}</p>
                        </div>
                        <a href="{{ route('admin.properties') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold transition flex items-center">
                            <i class="fas fa-arrow-left mr-2"></i>Назад к списку
                        </a>
                    </div>
                </div>

                @if($errors->any())
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="bg-primary-light border-l-4 border-primary text-primary-dark p-4 mb-6 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="bg-white rounded-lg shadow-lg p-6">
                    <form action="{{ route('admin.properties.update', $property->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                            <div class="lg:col-span-2">
                                <!-- Основная информация -->
                                <div class="mb-6">
                                    <h2 class="text-xl font-semibold text-primary-dark mb-4">Основная информация</h2>

                                    <div class="mb-4">
                                        <label for="title" class="block text-primary-dark font-semibold mb-2">Название объекта *</label>
                                        <input type="text" id="title" name="title" value="{{ old('title', $property->title) }}"
                                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition"
                                               required>
                                    </div>

                                    <div class="mb-4">
                                        <label for="description" class="block text-primary-dark font-semibold mb-2">Описание *</label>
                                        <textarea id="description" name="description" rows="4"
                                                  class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition"
                                                  required>{{ old('description', $property->description) }}</textarea>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <label for="city" class="block text-primary-dark font-semibold mb-2">Город *</label>
                                            <select id="city" name="city"
                                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition"
                                                    required>
                                                <option value="">Выберите город</option>
                                                @foreach($cities as $city)
                                                    <option value="{{ $city }}" {{ old('city', $property->city) == $city ? 'selected' : '' }}>{{ $city }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label for="type" class="block text-primary-dark font-semibold mb-2">Тип недвижимости *</label>
                                            <select id="type" name="type"
                                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition"
                                                    required>
                                                <option value="">Выберите тип</option>
                                                @foreach($types as $key => $value)
                                                    <option value="{{ $key }}" {{ old('type', $property->type) == $key ? 'selected' : '' }}>{{ $value }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="address" class="block text-primary-dark font-semibold mb-2">Адрес *</label>
                                        <input type="text" id="address" name="address" value="{{ old('address', $property->address) }}"
                                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition"
                                               required>
                                    </div>
                                </div>

                                <!-- Характеристики -->
                                <div class="mb-6">
                                    <h2 class="text-xl font-semibold text-primary-dark mb-4">Характеристики</h2>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div>
                                            <label for="price" class="block text-primary-dark font-semibold mb-2">Цена (₽) *</label>
                                            <input type="number" id="price" name="price" value="{{ old('price', $property->price) }}" min="0" step="1000"
                                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition"
                                                   required>
                                        </div>
                                        <div>
                                            <label for="area" class="block text-primary-dark font-semibold mb-2">Площадь (м²) *</label>
                                            <input type="number" id="area" name="area" value="{{ old('area', $property->area) }}" min="0" step="0.1"
                                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition"
                                                   required>
                                        </div>
                                        <div>
                                            <label for="rooms" class="block text-primary-dark font-semibold mb-2">Количество комнат</label>
                                            <input type="number" id="rooms" name="rooms" value="{{ old('rooms', $property->rooms) }}" min="0"
                                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition">
                                        </div>
                                    </div>
                                </div>

                                <!-- Координаты -->
                                <div class="mb-6">
                                    <h2 class="text-xl font-semibold text-primary-dark mb-4">Координаты на карте</h2>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label for="latitude" class="block text-primary-dark font-semibold mb-2">Широта</label>
                                            <input type="number" id="latitude" name="latitude" value="{{ old('latitude', $property->latitude) }}" step="any"
                                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition">
                                        </div>
                                        <div>
                                            <label for="longitude" class="block text-primary-dark font-semibold mb-2">Долгота</label>
                                            <input type="number" id="longitude" name="longitude" value="{{ old('longitude', $property->longitude) }}" step="any"
                                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition">
                                        </div>
                                    </div>
                                </div>

                                <!-- Карта -->
                                <div class="mb-6">
                                    <h2 class="text-xl font-semibold text-primary-dark mb-4">Выберите местоположение на карте</h2>
                                    <div id="map" class="h-96 rounded-lg border border-gray-300 mb-4"></div>
                                    <p class="text-sm text-gray-600">Кликните на карте, чтобы установить местоположение объекта</p>
                                </div>
                            </div>

                            <div class="lg:col-span-1">
                                <!-- Текущие изображения -->
                                @if($property->images && count($property->images) > 0)
                                    <div class="mb-6">
                                        <h2 class="text-xl font-semibold text-primary-dark mb-4">Текущие изображения</h2>
                                        <div class="grid grid-cols-2 gap-2">
                                            @foreach($property->images as $image)
                                                <div class="relative group">
                                                    <img src="{{ Storage::url($image) }}"
                                                         class="w-full h-32 object-cover rounded-lg shadow">
                                                    <button type="button"
                                                            onclick="removeImage('{{ $image }}')"
                                                            class="absolute top-1 right-1 bg-red-500 hover:bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                                        <i class="fas fa-times text-xs"></i>
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <!-- Новые изображения -->
                                <div class="mb-6">
                                    <h2 class="text-xl font-semibold text-primary-dark mb-4">Добавить изображения</h2>

                                    <div class="mb-4">
                                        <label for="images" class="block text-primary-dark font-semibold mb-2">Загрузить изображения</label>
                                        <input type="file" id="images" name="images[]" multiple accept="image/*"
                                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition">
                                        <p class="text-sm text-gray-600 mt-2">Можно выбрать несколько изображений</p>
                                    </div>

                                    <!-- Предпросмотр новых изображений -->
                                    <div id="image-preview" class="grid grid-cols-2 gap-2 mt-4"></div>
                                </div>

                                <!-- Статус -->
                                <div class="mb-6">
                                    <h2 class="text-xl font-semibold text-primary-dark mb-4">Статус</h2>

                                    <div class="flex items-center">
                                        <input type="checkbox" id="is_available" name="is_available" value="1"
                                               {{ old('is_available', $property->is_available) ? 'checked' : '' }}
                                               class="w-4 h-4 text-primary bg-gray-100 border-gray-300 rounded focus:ring-primary-light">
                                        <label for="is_available" class="ml-2 text-primary-dark font-medium">
                                            Доступно для показа
                                        </label>
                                    </div>
                                </div>

                                <!-- Кнопки -->
                                <div class="sticky top-4">
                                    <button type="submit"
                                            class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 px-6 rounded-lg transition transform hover:scale-105 mb-4">
                                        <i class="fas fa-save mr-2"></i>Обновить объект
                                    </button>
                                    <a href="{{ route('admin.properties') }}"
                                       class="w-full bg-gray-500 hover:bg-gray-600 text-white text-center font-bold py-4 px-6 rounded-lg transition block">
                                        Отмена
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>

    @section('scripts')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

        <script>
            // Инициализация карты
            const map = L.map('map').setView([55.7558, 37.6173], 10); // Москва по умолчанию

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            let marker;

            // Обработчик клика на карту
            map.on('click', function(e) {
                const { lat, lng } = e.latlng;

                // Обновляем значения полей
                document.getElementById('latitude').value = lat.toFixed(6);
                document.getElementById('longitude').value = lng.toFixed(6);

                // Удаляем предыдущий маркер
                if (marker) {
                    map.removeLayer(marker);
                }

                // Добавляем новый маркер
                marker = L.marker([lat, lng]).addTo(map)
                    .bindPopup('Местоположение объекта')
                    .openPopup();
            });

            // Если есть начальные координаты, установим маркер
            const initialLat = document.getElementById('latitude').value;
            const initialLng = document.getElementById('longitude').value;
            if (initialLat && initialLng) {
                marker = L.marker([initialLat, initialLng]).addTo(map)
                    .bindPopup('Местоположение объекта')
                    .openPopup();
                map.setView([initialLat, initialLng], 15);
            }

            // Предпросмотр изображений
            document.getElementById('images').addEventListener('change', function(e) {
                const preview = document.getElementById('image-preview');
                preview.innerHTML = '';

                const files = e.target.files;
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'w-full h-32 object-cover rounded-lg shadow';
                        preview.appendChild(img);
                    }

                    reader.readAsDataURL(file);
                }
            });

            // Форматирование цены при вводе
            document.getElementById('price').addEventListener('input', function(e) {
                const value = e.target.value.replace(/\D/g, '');
                e.target.value = value ? parseInt(value) : '';
            });
        </script>
    @endsection
@endsection