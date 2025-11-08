@extends('layout')

@section('content')
    <div class="container-fluid">
        <div class="row">
            @include('admin.partials.sidebar')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Редактировать объект недвижимости</h1>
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

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('admin.properties.update', $property->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-8">
                                    <!-- Основная информация -->
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Название объекта *</label>
                                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $property->title) }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Описание *</label>
                                        <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $property->description) }}</textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="city" class="form-label">Город *</label>
                                                <select class="form-control" id="city" name="city" required>
                                                    <option value="">Выберите город</option>
                                                    @foreach($cities as $city)
                                                        <option value="{{ $city }}" {{ old('city', $property->city) == $city ? 'selected' : '' }}>{{ $city }}</option>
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
                                                        <option value="{{ $key }}" {{ old('type', $property->type) == $key ? 'selected' : '' }}>{{ $value }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="address" class="form-label">Адрес *</label>
                                        <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $property->address) }}" required>
                                    </div>

                                    <!-- Характеристики -->
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="price" class="form-label">Цена (₽) *</label>
                                                <input type="number" class="form-control" id="price" name="price" value="{{ old('price', $property->price) }}" min="0" step="1000" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="area" class="form-label">Площадь (м²) *</label>
                                                <input type="number" class="form-control" id="area" name="area" value="{{ old('area', $property->area) }}" min="0" step="0.1" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="rooms" class="form-label">Количество комнат</label>
                                                <input type="number" class="form-control" id="rooms" name="rooms" value="{{ old('rooms', $property->rooms) }}" min="0">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Координаты -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="latitude" class="form-label">Широта</label>
                                                <input type="number" class="form-control" id="latitude" name="latitude" value="{{ old('latitude', $property->latitude) }}" step="any">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="longitude" class="form-label">Долгота</label>
                                                <input type="number" class="form-control" id="longitude" name="longitude" value="{{ old('longitude', $property->longitude) }}" step="any">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <!-- Текущие изображения -->
                                    @if($property->images && count($property->images) > 0)
                                        <div class="mb-3">
                                            <label class="form-label">Текущие изображения</label>
                                            <div class="current-images">
                                                @foreach($property->images as $image)
                                                    <div class="image-item mb-2 position-relative d-inline-block me-2">
                                                        <img src="{{ Storage::url($image) }}" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0" onclick="removeImage(this, '{{ $image }}')">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Новые изображения -->
                                    <div class="mb-3">
                                        <label for="images" class="form-label">Добавить изображения</label>
                                        <input type="file" class="form-control" id="images" name="images[]" multiple accept="image/*">
                                        <div class="form-text">Можно выбрать несколько изображений</div>
                                    </div>

                                    <!-- Предпросмотр новых изображений -->
                                    <div id="image-preview" class="mb-3"></div>

                                    <!-- Статус -->
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="is_available" name="is_available" value="1" {{ old('is_available', $property->is_available) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_available">Доступно для показа</label>
                                        </div>
                                    </div>

                                    <!-- Кнопки -->
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-primary-green">
                                            <i class="fas fa-save"></i> Обновить объект
                                        </button>
                                        <a href="{{ route('admin.properties') }}" class="btn btn-outline-secondary">Отмена</a>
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
            // Предпросмотр новых изображений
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

            // Удаление изображения
            function removeImage(button, imagePath) {
                if (confirm('Удалить это изображение?')) {
                    // Отправляем AJAX запрос для удаления изображения
                    fetch('{{ route("admin.properties.update", $property->id) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            _method: 'PUT',
                            remove_image: imagePath
                        })
                    }).then(response => {
                        if (response.ok) {
                            button.closest('.image-item').remove();
                        }
                    });
                }
            }

            // Удаление изображения через AJAX
            function removeImage(button, imagePath) {
                if (confirm('Удалить это изображение?')) {
                    const imageItem = button.closest('.image-item');

                    fetch('{{ route("admin.properties.remove-image", $property->id) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            image_path: imagePath
                        })
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                imageItem.remove();
                                // Показываем уведомление
                                const alert = document.createElement('div');
                                alert.className = 'alert alert-success alert-dismissible fade show mt-3';
                                alert.innerHTML = `
                    Изображение удалено
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                                document.querySelector('main').insertBefore(alert, document.querySelector('.card'));
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Ошибка при удалении изображения');
                        });
                }
            }
        </script>
    @endsection
@endsection