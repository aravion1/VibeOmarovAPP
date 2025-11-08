@extends('layout')

@section('content')
    <div class="container-fluid">
        <div class="row">
            @include('admin.partials.sidebar')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Заявки на консультацию</h1>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя</th>
                            <th>Телефон</th>
                            <th>Город</th>
                            <th>Статус</th>
                            <th>Дата</th>
                            <th>Действия</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($consultations as $consultation)
                            <tr>
                                <td>{{ $consultation->id }}</td>
                                <td>{{ $consultation->name }}</td>
                                <td>{{ $consultation->phone }}</td>
                                <td>{{ $consultation->city }}</td>
                                <td>
                                    @if($consultation->processed)
                                        <span class="badge bg-success">Обработана</span>
                                    @else
                                        <span class="badge bg-warning">Новая</span>
                                    @endif
                                </td>
                                <td>{{ $consultation->created_at->format('d.m.Y H:i') }}</td>
                                <td>
                                    @if(!$consultation->processed)
                                        <form action="{{ route('admin.consultations.process', $consultation->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-check"></i> Обработано
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.consultations.destroy', $consultation->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Удалить эту заявку?')">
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