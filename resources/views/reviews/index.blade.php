@extends('layout')

@section('content')
    <section class="py-16 bg-background">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-primary-dark mb-4">Отзывы наших клиентов</h1>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Более 5 лет мы помогаем людям обрести свое жилье. Вот что говорят наши клиенты о сотрудничестве с нами.
                </p>
            </div>

            @if($reviews->count() > 0)
                <!-- Сетка отзывов -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                    @foreach($reviews as $review)
                        <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 bg-primary-light rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-user text-primary-dark text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-primary-dark">{{ $review->author_name }}</h4>
                                    <div class="flex text-yellow-400">
                                        @for($i = 0; $i < $review->rating; $i++)
                                            <i class="fas fa-star"></i>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                            <p class="text-gray-700 italic mb-4">"{{ $review->content }}"</p>
                            <p class="text-sm text-gray-500 text-right">{{ $review->created_at->format('d.m.Y') }}</p>
                        </div>
                    @endforeach
                </div>

                <!-- Пагинация -->
                <div class="flex justify-center">
                    <div class="flex items-center space-x-2">
                        @if($reviews->onFirstPage())
                            <span class="px-3 py-2 bg-gray-200 text-gray-400 rounded-lg cursor-not-allowed">
                            <i class="fas fa-chevron-left"></i>
                        </span>
                        @else
                            <a href="{{ $reviews->previousPageUrl() }}" class="px-3 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        @endif

                        @foreach(range(1, $reviews->lastPage()) as $page)
                            @if($page == $reviews->currentPage())
                                <span class="px-3 py-2 bg-primary-dark text-white rounded-lg">{{ $page }}</span>
                            @else
                                <a href="{{ $reviews->url($page) }}" class="px-3 py-2 bg-primary text-white rounded-lg hover:bg-primary-dark transition">{{ $page }}</a>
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
            @else
                <div class="text-center py-12">
                    <i class="fas fa-star text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600 text-lg mb-4">Пока нет отзывов</p>
                    <a href="{{ route('home') }}#reviews" class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-semibold transition">
                        Оставить первый отзыв
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection