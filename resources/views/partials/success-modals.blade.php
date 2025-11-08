<!-- Модальное окно успешной отправки консультации -->
<div id="successConsultationModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-lg max-w-md w-full p-8 text-center">
        <div class="w-20 h-20 bg-primary-light rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-check text-primary-dark text-3xl"></i>
        </div>
        <h3 class="text-2xl font-bold text-primary-dark mb-4">Заявка отправлена!</h3>
        <p class="text-gray-600 mb-6">
            Спасибо за вашу заявку! Наш специалист свяжется с вами в ближайшее время для бесплатной консультации.
        </p>
        <button onclick="closeSuccessConsultationModal()"
                class="bg-primary hover:bg-primary-dark text-white px-8 py-3 rounded-lg font-semibold transition transform hover:scale-105">
            Понятно
        </button>
    </div>
</div>

<!-- Модальное окно успешной отправки отзыва -->
<div id="successReviewModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-lg max-w-md w-full p-8 text-center">
        <div class="w-20 h-20 bg-primary-light rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-star text-primary-dark text-3xl"></i>
        </div>
        <h3 class="text-2xl font-bold text-primary-dark mb-4">Отзыв отправлен!</h3>
        <p class="text-gray-600 mb-6">
            Благодарим за ваш отзыв! После проверки модератором он будет опубликован на сайте.
        </p>
        <button onclick="closeSuccessReviewModal()"
                class="bg-primary hover:bg-primary-dark text-white px-8 py-3 rounded-lg font-semibold transition transform hover:scale-105">
            Понятно
        </button>
    </div>
</div>

<script>
    // Функции для модальных окон успеха
    function closeSuccessConsultationModal() {
        document.getElementById('successConsultationModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    function closeSuccessReviewModal() {
        document.getElementById('successReviewModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    function showSuccessConsultationModal() {
        document.getElementById('successConsultationModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function showSuccessReviewModal() {
        document.getElementById('successReviewModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    // Проверка сессий и параметров URL при загрузке страницы
    document.addEventListener('DOMContentLoaded', function() {
        // Проверка параметров URL
        const urlParams = new URLSearchParams(window.location.search);

        if (urlParams.has('consultation_success')) {
            showSuccessConsultationModal();
            // Убираем параметр из URL без перезагрузки
            const newUrl = window.location.pathname + window.location.search.replace(/[?&]consultation_success=/, '');
            window.history.replaceState({}, document.title, newUrl);
        }

        if (urlParams.has('review_success')) {
            showSuccessReviewModal();
            // Убираем параметр из URL без перезагрузки
            const newUrl = window.location.pathname + window.location.search.replace(/[?&]review_success=/, '');
            window.history.replaceState({}, document.title, newUrl);
        }

        // Проверка flash-сообщений (если используем with())
        @if(session('consultation_success'))
        showSuccessConsultationModal();
        @endif

        @if(session('review_success'))
        showSuccessReviewModal();
        @endif
    });

    // Закрытие модальных окон при клике вне области
    document.getElementById('successConsultationModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeSuccessConsultationModal();
        }
    });

    document.getElementById('successReviewModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeSuccessReviewModal();
        }
    });

    // Закрытие по ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSuccessConsultationModal();
            closeSuccessReviewModal();
        }
    });
</script>