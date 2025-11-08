@extends('layout')

@section('content')
    <div class="container py-5">
        @if($property)
            <div class="row">
                <div class="col-md-8">
                    <!-- Изображения -->
                    @if($property->images && count($property->images) > 0)
                        <div id="propertyCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @foreach($property->images as $key => $image)
                                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                        <img src="{{ Storage::url($image) }}" class="d-block w-100" alt="{{ $property->title }}" style="height: 400px; object-fit: cover;">
                                    </div>
                                @endforeach
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#propertyCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#propertyCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        </div>
                    @endif

                    <!-- Описание -->
                    <h1 class="text-primary-green">{{ $property->title }}</h1>
                    <p class="lead">{{ $property->description }}</p>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="text-primary-green">{{ number_format($property->price, 0, ',', ' ') }} ₽</h3>

                            <div class="mb-3">
                                <strong>Адрес:</strong>
                                <p>{{ $property->address }}, {{ $property->city }}</p>
                            </div>

                            <div class="row mb-3">
                                <div class="col-6">
                                    <strong>Площадь:</strong>
                                    <p>{{ $property->area }} м²</p>
                                </div>
                                @if($property->rooms)
                                    <div class="col-6">
                                        <strong>Комнат:</strong>
                                        <p>{{ $property->rooms }}</p>
                                    </div>
                                @endif
                            </div>

                            <button class="btn btn-primary-green w-100" data-bs-toggle="modal" data-bs-target="#consultationModal">
                                Записаться на просмотр
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-danger">
                Объект недвижимости не найден.
            </div>
        @endif
    </div>
@endsection