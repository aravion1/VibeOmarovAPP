<!-- Модальное окно консультации -->
<div id="consultationModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-lg max-w-md w-full p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-2xl font-bold text-primary-dark">Бесплатная консультация</h3>
            <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form action="{{ route('consultations.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-primary-dark font-semibold mb-2">Как к вам обращаться?</label>
                    <input type="text" name="name" required
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition">
                </div>
                <div>
                    <label class="block text-primary-dark font-semibold mb-2">Номер телефона для связи</label>
                    <input type="tel" name="phone" id="phoneInput" required
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition"
                           placeholder="+7 (___) ___-__-__">
                </div>
                <div>
                    <label class="block text-primary-dark font-semibold mb-2">Город в котором ищете недвижимость</label>
                    <select name="city" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary-light outline-none transition">
                        <option value="">Выберите город</option>
                        <option value="Москва">Москва</option>
                        <option value="Санкт-Петербург">Санкт-Петербург</option>
                        <option value="Новосибирск">Новосибирск</option>
                        <option value="Краснодар">Краснодар</option>
                        <option value="Казань">Казань</option>
                    </select>
                </div>
            </div>
            <button type="submit"
                    class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 px-6 rounded-lg mt-6 transition transform hover:scale-105">
                Отправить заявку
            </button>
            <p class="text-sm text-gray-600 mt-4 text-center">
                Нажимая кнопку, вы соглашаетесь с
                <a href="{{ route('privacy') }}" class="text-primary hover:underline">политикой конфиденциальности</a>
            </p>
        </form>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/imask/6.4.3/imask.min.js"></script>
<script>
    // Маска для телефона
    document.addEventListener('DOMContentLoaded', function() {
        const phoneInput = document.getElementById('phoneInput');
        if (phoneInput) {
            const phoneMask = IMask(phoneInput, {
                mask: '+{7} (000) 000-00-00',
                lazy: false
            });
        }

        // Функции для модального окна
        window.openModal = function() {
            document.getElementById('consultationModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        window.closeModal = function() {
            document.getElementById('consultationModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Закрытие модалки при клике вне ее области
        document.getElementById('consultationModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    });
</script>