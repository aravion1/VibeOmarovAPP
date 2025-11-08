<aside class="w-64 bg-primary-dark text-white min-h-screen">
    <div class="p-4">
        <h2 class="text-xl font-bold mb-8">Админ-панель</h2>

        <nav>
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-primary-dark font-semibold' : 'hover:bg-primary-light hover:text-primary-dark' }}">
                        <i class="fas fa-tachometer-alt mr-3"></i>
                        Дашборд
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.properties') }}"
                       class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.properties*') ? 'bg-primary text-primary-dark font-semibold' : 'hover:bg-primary-light hover:text-primary-dark' }}">
                        <i class="fas fa-home mr-3"></i>
                        Недвижимость
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.reviews') }}"
                       class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.reviews*') ? 'bg-primary text-primary-dark font-semibold' : 'hover:bg-primary-light hover:text-primary-dark' }}">
                        <i class="fas fa-star mr-3"></i>
                        Отзывы
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.consultations') }}"
                       class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.consultations*') ? 'bg-primary text-primary-dark font-semibold' : 'hover:bg-primary-light hover:text-primary-dark' }}">
                        <i class="fas fa-phone mr-3"></i>
                        Заявки
                    </a>
                </li>
            </ul>

            <div class="mt-8 pt-8 border-t border-primary-light">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('home') }}"
                           class="flex items-center px-4 py-3 rounded-lg transition hover:bg-primary-light hover:text-primary-dark">
                            <i class="fas fa-external-link-alt mr-3"></i>
                            На сайт
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</aside>