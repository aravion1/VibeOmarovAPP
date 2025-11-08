@extends('layout')

@section('content')
    <div class="container-fluid">
        <div class="row">
            @include('admin.partials.sidebar')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Управление недвижимостью</h1>
                    <a href="{{ route('admin.properties.create') }}" class="btn btn-primary-green">
                        <i class="fas fa-plus"></i> Добавить объект
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Название</th>
                            <th>Город</th>
                            <th>Цена</th>
                            <th>Тип</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($properties as $property)
                            <tr>
                                <td>{{ $property->id }}</td>
                                <td>{{ $property->title }}</td>
                                <td>{{ $property->city }}</td>
                                <td>{{ number_format($property->price, 0, ',', ' ') }} ₽</td>
                                <td>
                                    @switch($property->type)
                                        @case('apartment') Квартира @break
                                        @case('house') Дом @break
                                        @case('commercial') Коммерческая @break
                                        @case('land') Земельный участок @break
                                    @endswitch
                                </td>
                                <td>
                                    @if($property->is_available)
                                        <span class="badge bg-success">Доступно</span>
                                    @else
                                        <span class="badge bg-secondary">Недоступно</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('property.show', $property->id) }}" class="btn btn-sm btn-outline-primary" target="_blank">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.properties.edit', $property->id) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.properties.destroy', $property->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Удалить этот объект?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
@endsection