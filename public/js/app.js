/**
 * Минимальное поведение интерфейса: подтверждение удаления
 * и закрытие уведомления. Всё остальное работает без JS.
 */
document.addEventListener('DOMContentLoaded', () => {
    // Удаление необратимо, поэтому спрашиваем подтверждение у пользователя.
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.dataset.confirm || 'Выполнить действие?';

            if (!window.confirm(message)) {
                event.preventDefault();
                return;
            }

            const button = form.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
            }
        });
    });

    const flash = document.querySelector('.flash');
    if (!flash) {
        return;
    }

    const close = () => {
        flash.style.opacity = '0';
        flash.style.transform = 'translateY(-6px)';
        window.setTimeout(() => flash.remove(), 180);
    };

    flash.querySelector('[data-dismiss-flash]')?.addEventListener('click', close);
    window.setTimeout(() => {
        if (flash.isConnected) {
            close();
        }
    }, 8000);
});
