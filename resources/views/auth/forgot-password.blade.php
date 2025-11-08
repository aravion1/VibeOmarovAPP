@extends('layout')

@section('content')
    <div class="min-h-screen bg-background flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div>
                <div class="flex justify-center">
                    <i class="fas fa-key text-4xl text-primary mb-4"></i>
                </div>
                <h2 class="mt-2 text-center text-3xl font-bold text-primary-dark">
                    Восстановление пароля
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Введите ваш email для восстановления пароля
                </p>
            </div>

            @if (session('status'))
                <div class="bg-primary-light border-l-4 border-primary text-primary-dark p-4 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <form class="mt-8 space-y-6" action="{{ route('password.email') }}" method="POST">
                @csrf
                <div>
                    <label for="email" class="sr-only">Email адрес</label>
                    <input id="email" name="email" type="email" autocomplete="email" required
                           class="relative block w-full px-3 py-4 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-primary focus:border-primary focus:z-10 sm:text-sm @error('email') border-red-500 @enderror"
                           placeholder="Email адрес" value="{{ old('email') }}">
                    @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <button type="submit"
                            class="group relative w-full flex justify-center py-4 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition transform hover:scale-105">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <i class="fas fa-paper-plane text-primary-light group-hover:text-primary-lighter"></i>
                    </span>
                        Отправить ссылку для восстановления
                    </button>
                </div>

                <div class="text-center">
                    <a class="text-sm text-primary hover:text-primary-dark transition" href="{{ route('login') }}">
                        ← Вернуться к входу
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection