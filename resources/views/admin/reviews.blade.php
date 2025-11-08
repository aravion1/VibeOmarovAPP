@extends('layout')

@section('content')
    <div class="min-h-screen bg-background">
        <div class="flex">
            <!-- Sidebar -->
            @include('admin.partials.sidebar')

            <!-- Main content -->
            <main class="flex-1 p-8">
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-primary-dark">Управление отзывами</h1>
                    <p class="text-gray-600">Модерация и управление отзывами клиентов</p>
                </div>

                @if(session('success'))
                    <div class="bg-primary-light border-l-4 border-primary text-primary-dark p-4 mb-6 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Таблица отзывов -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-primary-dark text-white">
                            <tr>
                                <th class="px-6 py-4 text-left">ID</th>
                                <th class="px-6 py-4 text-left">Автор</th>
                                <th class="px-6 py-4 text-left">Отзыв</th>
                                <th class="px-6 py-4 text-left">Рейтинг</th>
                                <th class="px-6 py-4 text-left">Статус</th>
                                <th class="px-6 py-4 text-left">Дата</th>
                                <th class="px-6 py-4 text-left">Действия</th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                            @foreach($reviews as $review)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4">{{ $review->id }}</td>
                                    <td class="px-6 py-4 font-medium">{{ $review->author_name }}</td>
                                    <td class="px-6 py-4">
                                        <div class="max-w-xs">
                                            <p class="truncate">{{ $review->content }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex text-yellow-400">
                                            @for($i = 0; $i < $review->rating; $i++)
                                                <i class="fas fa-star"></i>
                                            @endfor
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($review->is_approved)
                                            <span class="bg-primary-light text-primary-dark px-3 py-1 rounded-full text-sm font-semibold">
                                            Одобрен
                                        </span>
                                        @else
                                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
                                            На модерации
                                        </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $review->created_at->format('d.m.Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex space-x-2">
                                            @if(!$review->is_approved)
                                                <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                            class="bg-green-100 hover:bg-green-200 text-green-700 p-2 rounded transition"
                                                            title="Одобрить">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route('admin.reviews.destroy', $review->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Удалить этот отзыв?')">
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

                    @if($reviews->isEmpty())
                        <div class="text-center py-12">
                            <i class="fas fa-star text-4xl text-gray-400 mb-4"></i>
                            <p class="text-gray-600 text-lg">Нет отзывов для модерации</p>
                        </div>
                    @endif
                </div>

                <!-- Пагинация -->
                @if($reviews->hasPages())
                    <div class="mt-6">
                        <div class="flex justify-between items-center">
                            <div class="text-sm text-gray-600">
                                Показано с {{ $reviews->firstItem() }} по {{ $reviews->lastItem() }} из {{ $reviews->total() }} отзывов
                            </div>
                            <div class="flex space-x-2">
                                @if($reviews->onFirstPage())
                                    <span class="px-3 py-2 bg-gray-200 text-gray-400 rounded-lg cursor-not-allowed">
                    <i class="fas fa-chevron-left"></i>
                </span>
                                @else
                                    <a href="{{ $reviews->previousPageUrl() }}" class="px-3 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                @endif

                                @foreach($reviews->getUrlRange(1, $reviews->lastPage()) as $page => $url)
                                    @if($page == $reviews->currentPage())
                                        <span class="px-3 py-2 bg-primary-dark text-white rounded-lg">{{ $page }}</span>
                                    @else
                                        <a href="{{ $url }}" class="px-3 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition">{{ $page }}</a>
                                    @endif
                                @endforeach

                                @if($reviews->hasMorePages())
                                    <a href="{{ $reviews->nextPageUrl() }}" class="px-3 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition">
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