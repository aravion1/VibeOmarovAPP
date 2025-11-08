@extends('layout')

@section('content')
    <div class="container py-5">
        <h1 class="text-primary-green mb-4">Недвижимость в городе {{ $city }}</h1>

        @if($properties->count() > 0)
            <div class="row">
                @foreach($properties as $property)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            @if($property->images && count($property->images) > 0)
                                <img src="{{ Storage::url($property->images[0]) }}" class="card-img-top" alt="{{ $property->title }}" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fas fa-home fa-3x text-muted"></i>
                                </div>
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">{{ $property->title }}</h5>
                                <p class="card-text">{{ Str::limit($property->description, 100) }}</p>
                                <p class="text-primary-green fw-bold">{{ number_format($property->price, 0, ',', ' ') }} ₽</p>
                                <p class="text-muted">{{ $property->area }} м²</p>
                            </div>
                            <div class="card-footer">
                                <a href="{{ route('property.show', $property->id) }}" class="btn btn-primary-green btn-sm">Подробнее</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info">
                В этом городе пока нет доступной недвижимости.
            </div>
        @endif
    </div>
@endsection