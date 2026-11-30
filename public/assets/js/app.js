// Минимальный JS: только уведомления и подтверждение удаления

// Показать уведомление
function toast(message, type = 'success') {
    const el = document.createElement('div');
    el.className = 'toast ' + type;
    el.textContent = message;
    document.body.appendChild(el);
    setTimeout(() => el.remove(), 3000);
}

// Подтверждение удаления
function confirmDelete(message = 'Нест кардан мехоҳед?') {
    return confirm(message);
}

// Автоматическое скрытие уведомлений через 3 секунды
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.toast').forEach(t => {
        setTimeout(() => t.remove(), 3000);
    });
});