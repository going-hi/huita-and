/**
 * Лёгкие улучшения UI (Bootstrap уже подключает collapse для меню).
 */
document.addEventListener('DOMContentLoaded', function () {
    if (typeof bootstrap === 'undefined' || !bootstrap.Alert) {
        return;
    }
    document.querySelectorAll('.auto-dismiss-alert').forEach(function (el) {
        setTimeout(function () {
            try {
                bootstrap.Alert.getOrCreateInstance(el).close();
            } catch (e) { /* ignore */ }
        }, 5200);
    });
});
