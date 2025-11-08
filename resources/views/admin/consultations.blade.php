@extends('layout')

@section('content')
    <div class="min-h-screen bg-background">
        <div class="flex">
            <!-- Sidebar -->
            @include('admin.partials.sidebar')

            <!-- Main content -->
            <main class="flex-1 p-8">
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-primary-dark">Заявки на консультацию</h1>
                    <p class="text-gray-600">Управление заявками от клиентов</p>
                </div>

                @if(session('success'))
                    <div class="bg-primary-light border-l-4 border-primary text-primary-dark p-4 mb-6 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Таблица заявок -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-primary-dark text-white">
                            <tr>
                                <th class="px-6 py-4 text-left">ID</th>
                                <th class="px-6 py-4 text-left">Имя</th>
                                <th class="px-6 py-4 text-left">Телефон</th>
                                <th class="px-6 py-4 text-left">Город</th>
                                <th class="px-6 py-4 text-left">Статус</th>
                                <th class="px-6 py-4 text-left">Дата</th>
                                <th class="px-6 py-4 text-left">Действия</th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                            @foreach($consultations as $consultation)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">{{ $consultation->id }}</td>
                                    <td class="px-6 py-4 font-medium">{{ $consultation->name }}</td>
                                    <td class="px-6 py-4">
                                        <a href="tel:{{ $consultation->phone }}" class="text-primary hover:underline">
                                            {{ $consultation->phone }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4">{{ $consultation->city }}</td>
                                    <td class="px-6 py-4">
                                        @if($consultation->processed)
                                            <span class="bg-primary-light text-primary-dark px-3 py-1 rounded-full text-sm font-semibold">
                                            Обработана
                                        </span>
                                        @else
                                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
                                            Новая
                                        </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $consultation->created_at->format('d.m.Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex space-x-2">
                                            @if(!$consultation->processed)
                                                <form action="{{ route('admin.consultations.process', $consultation->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                            class="bg-green-100 hover:bg-green-200 text-green-700 p-2 rounded transition"
                                                            title="Отметить как обработанную">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route('admin.consultations.destroy', $consultation->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Удалить эту заявку?')">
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

                    @if($consultations->isEmpty())
                        <div class="text-center py-12">
                            <i class="fas fa-phone text-4xl text-gray-400 mb-4"></i>
                            <p class="text-gray-600 text-lg">Нет заявок на консультацию</p>
                        </div>
                    @endif
                </div>

                <!-- Пагинация -->
                <!-- Пагинация -->
                @if($consultations->hasPages())
                    <div class="mt-6">
                        <div class="flex justify-between items-center">
                            <div class="text-sm text-gray-600">
                                Показано с {{ $consultations->firstItem() }} по {{ $consultations->lastItem() }} из {{ $consultations->total() }} заявок
                            </div>
                            <div class="flex space-x-2">
                                @if($consultations->onFirstPage())
                                    <span class="px-3 py-2 bg-gray-200 text-gray-400 rounded-lg cursor-not-allowed">
                    <i class="fas fa-chevron-left"></i>
                </span>
                                @else
                                    <a href="{{ $consultations->previousPageUrl() }}" class="px-3 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                @endif

                                @foreach($consultations->getUrlRange(1, $consultations->lastPage()) as $page => $url)
                                    @if($page == $consultations->currentPage())
                                        <span class="px-3 py-2 bg-primary-dark text-white rounded-lg">{{ $page }}</span>
                                    @else
                                        <a href="{{ $url }}" class="px-3 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition">{{ $page }}</a>
                                    @endif
                                @endforeach

                                @if($consultations->hasMorePages())
                                    <a href="{{ $consultations->nextPageUrl() }}" class="px-3 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition">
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