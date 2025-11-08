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
                            <h1 class="text-3xl font-bold text-primary-dark">Управление недвижимостью</h1>
                            <p class="text-gray-600">Список всех объектов недвижимости</p>
                        </div>
                        <a href="{{ route('admin.properties.create') }}"
                           class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-semibold transition flex items-center">
                            <i class="fas fa-plus mr-2"></i>Добавить объект
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="bg-primary-light border-l-4 border-primary text-primary-dark p-4 mb-6 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Таблица недвижимости -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-primary-dark text-white">
                            <tr>
                                <th class="px-6 py-4 text-left">ID</th>
                                <th class="px-6 py-4 text-left">Название</th>
                                <th class="px-6 py-4 text-left">Город</th>
                                <th class="px-6 py-4 text-left">Цена</th>
                                <th class="px-6 py-4 text-left">Тип</th>
                                <th class="px-6 py-4 text-left">Статус</th>
                                <th class="px-6 py-4 text-left">Действия</th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                            @foreach($properties as $property)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">{{ $property->id }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            @if($property->images && count($property->images) > 0)
                                                <img src="{{ Storage::url($property->images[0]) }}"
                                                     alt="{{ $property->title }}"
                                                     class="w-12 h-12 object-cover rounded mr-3">
                                            @else
                                                <div class="w-12 h-12 bg-primary-light rounded flex items-center justify-center mr-3">
                                                    <i class="fas fa-home text-primary-dark"></i>
                                                </div>
                                            @endif
                                            <span class="font-medium">{{ $property->title }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">{{ $property->city }}</td>
                                    <td class="px-6 py-4 font-semibold text-primary">
                                        {{ number_format($property->price, 0, ',', ' ') }} ₽
                                    </td>
                                    <td class="px-6 py-4">
                                        @switch($property->type)
                                            @case('apartment') Квартира @break
                                            @case('house') Дом @break
                                            @case('commercial') Коммерческая @break
                                            @case('land') Земельный участок @break
                                        @endswitch
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($property->is_available)
                                            <span class="bg-primary-light text-primary-dark px-3 py-1 rounded-full text-sm font-semibold">
                                            Доступно
                                        </span>
                                        @else
                                            <span class="bg-gray-300 text-gray-700 px-3 py-1 rounded-full text-sm font-semibold">
                                            Недоступно
                                        </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('property.show', $property->id) }}"
                                               target="_blank"
                                               class="bg-blue-100 hover:bg-blue-200 text-blue-700 p-2 rounded transition"
                                               title="Просмотр">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.properties.edit', $property->id) }}"
                                               class="bg-green-100 hover:bg-green-200 text-green-700 p-2 rounded transition"
                                               title="Редактировать">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.properties.destroy', $property->id) }}"
                                                  method="POST"
                                                  class="inline"
                                                  onsubmit="return confirm('Удалить этот объект?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="bg-red-100 hover:bg-red-200 text-red-700 p-2 rounded transition"
                                                        title="Удалить">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($properties->isEmpty())
                        <div class="text-center py-12">
                            <i class="fas fa-home text-4xl text-gray-400 mb-4"></i>
                            <p class="text-gray-600 text-lg">Нет объектов недвижимости</p>
                            <a href="{{ route('admin.properties.create') }}"
                               class="inline-block mt-4 bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-semibold transition">
                                Добавить первый объект
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Пагинация -->
                @if($properties->hasPages())
                    <div class="mt-6">
                        <div class="flex justify-between items-center">
                            <div class="text-sm text-gray-600">
                                Показано с {{ $properties->firstItem() }} по {{ $properties->lastItem() }} из {{ $properties->total() }} объектов
                            </div>
                            <div class="flex space-x-2">
                                <!-- Кнопка "Назад" -->
                                @if($properties->onFirstPage())
                                    <span class="px-3 py-2 bg-gray-200 text-gray-400 rounded-lg cursor-not-allowed">
                    <i class="fas fa-chevron-left"></i>
                </span>
                                @else
                                    <a href="{{ $properties->previousPageUrl() }}" class="px-3 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                @endif

                                <!-- Номера страниц -->
                                @foreach($properties->getUrlRange(1, $properties->lastPage()) as $page => $url)
                                    @if($page == $properties->currentPage())
                                        <span class="px-3 py-2 bg-primary-dark text-white rounded-lg">{{ $page }}</span>
                                    @else
                                        <a href="{{ $url }}" class="px-3 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition">{{ $page }}</a>
                                    @endif
                                @endforeach

                                <!-- Кнопка "Вперед" -->
                                @if($properties->hasMorePages())
                                    <a href="{{ $properties->nextPageUrl() }}" class="px-3 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                @else
                                    <span class="px-3 py-2 bg-gray-200 text-gray-400 rounded-lg cursor-not-allowed">
                    <i class="fas fa-chevron-right"></i>
                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </main>
        </div>
    </div>
@endsection