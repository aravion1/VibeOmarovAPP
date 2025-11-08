@extends('layout')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-none d-md-block bg-light sidebar">
                <div class="sidebar-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-tachometer-alt"></i>
                                Дашборд
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.properties') }}">
                                <i class="fas fa-home"></i>
                                Недвижимость
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.reviews') }}">
                                <i class="fas fa-star"></i>
                                Отзывы
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.consultations') }}">
                                <i class="fas fa-phone"></i>
                                Заявки
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Панель управления</h1>
                </div>

                <!-- Статистика -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="card text-white bg-primary-green mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Новые заявки</h5>
                                <p class="card-text display-4">{{ $newConsultationsCount }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-white bg-primary-green mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Новые отзывы</h5>
                                <p class="card-text display-4">{{ $newReviewsCount }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-white bg-primary-green mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Объекты недвижимости</h5>
                                <p class="card-text display-4">{{ $propertiesCount }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection