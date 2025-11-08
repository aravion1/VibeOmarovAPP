@extends('layout')

@section('content')
    <div class="container-fluid">
        <div class="row">
            @include('admin.partials.sidebar')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Добавить объект недвижимости</h1>
                    <a href="{{ route('admin.properties') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Назад к списку
                    </a>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('admin.properties.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-md-8">
                                    <!-- Основная информация -->
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Название объекта *</label>
                                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Описание *</label>
                                        <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="city" class="form-label">Город *</label>
                                                <select class="form-control" id="city" name="city" required>
                                                    <option value="">Выберите город</option>
                                                    @foreach($cities as $city)
                                                        <option value="{{ $city }}" {{ old('city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="type" class="form-label">Тип недвижимости *</label>
                                                <select class="form-control" id="type" name="type" required>
                                                    <option value="">Выберите тип</option>
                                                    @foreach($types as $key => $value)
                                                        <option value="{{ $key }}" {{ old('type') == $key ? 'selected' : '' }}>{{ $value }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="address" class="form-label">Адрес *</label>
                                        <input type="text" class="form-control" id="address" name="address" value="{{ old('address') }}" required>
                                    </div>

                                    <!-- Характеристики -->
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="price" class="form-label">Цена (₽) *</label>
                                                <input type="number" class="form-control" id="price" name="price" value="{{ old('price') }}" min="0" step="1000" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="area" class="form-label">Площадь (м²) *</label>
                                                <input type="number" class="form-control" id="area" name="area" value="{{ old('area') }}" min="0" step="0.1" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="rooms" class="form-label">Количество комнат</label>
                                                <input type="number" class="form-control" id="rooms" name="rooms" value="{{ old('rooms') }}" min="0">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Координаты -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="latitude" class="form-label">Широта</label>
                                                <input type="number" class="form-control" id="latitude" name="latitude" value="{{ old('latitude') }}" step="any">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="longitude" class="form-label">Долгота</label>
                                                <input type="number" class="form-control" id="longitude" name="longitude" value="{{ old('longitude') }}" step="any">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <!-- Изображения -->
                                    <div class="mb-3">
                                        <label for="images" class="form-label">Изображения</label>
                                        <input type="file" class="form-control" id="images" name="images[]" multiple accept="image/*">
                                        <div class="form-text">Можно выбрать несколько изображений</div>
                                    </div>

                                    <!-- Предпросмотр изображений -->
                                    <div id="image-preview" class="mb-3"></div>

                                    <!-- Статус -->
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="is_available" name="is_available" value="1" checked>
                                            <label class="form-check-label" for="is_available">Доступно для показа</label>
                                        </div>
                                    </div>

                                    <!-- Кнопка сохранения -->
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-primary-green">
                                            <i class="fas fa-save"></i> Сохранить объект
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    @section('scripts')
        <script>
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
                        img.className = 'img-thumbnail me-2 mb-2';
                        img.style.maxWidth = '100px';
                        img.style.maxHeight = '100px';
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