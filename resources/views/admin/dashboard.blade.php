@extends('layout')

@section('content')
    <div class="min-h-screen bg-background">
        <div class="flex">
            <!-- Sidebar -->
            @include('admin.partials.sidebar')

            <!-- Main content -->
            <main class="flex-1 p-8">
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-primary-dark">Панель управления</h1>
                    <p class="text-gray-600">Обзор статистики и активности</p>
                </div>

                <!-- Статистика -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <div class="flex items-center">
                            <div class="bg-primary-light rounded-full p-3 mr-4">
                                <i class="fas fa-phone text-primary-dark text-xl"></i>
                            </div>
                            <div>
                                <p class="text-gray-600">Новые заявки</p>
                                <p class="text-3xl font-bold text-primary-dark">{{ $newConsultationsCount }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <div class="flex items-center">
                            <div class="bg-primary-light rounded-full p-3 mr-4">
                                <i class="fas fa-star text-primary-dark text-xl"></i>
                            </div>
                            <div>
                                <p class="text-gray-600">Новые отзывы</p>
                                <p class="text-3xl font-bold text-primary-dark">{{ $newReviewsCount }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <div class="flex items-center">
                            <div class="bg-primary-light rounded-full p-3 mr-4">
                                <i class="fas fa-home text-primary-dark text-xl"></i>
                            </div>
                            <div>
                                <p class="text-gray-600">Объекты недвижимости</p>
                                <p class="text-3xl font-bold text-primary-dark">{{ $propertiesCount }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Быстрые действия -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-semibold text-primary-dark mb-4">Быстрые действия</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <a href="{{ route('admin.properties.create') }}"
                           class="bg-primary hover:bg-primary-dark text-white text-center py-3 px-4 rounded-lg transition transform hover:scale-105">
                            <i class="fas fa-plus mr-2"></i>Добавить объект
                        </a>
                        <a href="{{ route('admin.properties') }}"
                           class="bg-primary-light hover:bg-primary text-primary-dark text-center py-3 px-4 rounded-lg transition transform hover:scale-105">
                            <i class="fas fa-home mr-2"></i>Все объекты
                        </a>
                        <a href="{{ route('admin.reviews') }}"
                           class="bg-primary-light hover:bg-primary text-primary-dark text-center py-3 px-4 rounded-lg transition transform hover:scale-105">
                            <i class="fas fa-star mr-2"></i>Управление отзывами
                        </a>
                        <a href="{{ route('admin.consultations') }}"
                           class="bg-primary-light hover:bg-primary text-primary-dark text-center py-3 px-4 rounded-lg transition transform hover:scale-105">
                            <i class="fas fa-phone mr-2"></i>Заявки
                        </a>
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection