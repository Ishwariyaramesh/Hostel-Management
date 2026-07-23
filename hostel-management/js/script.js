// ============ Hostel Management System - Front-end helpers ============

// Confirm before delete actions
document.addEventListener('click', function (e) {
    if (e.target.matches('.confirm-delete')) {
        const msg = e.target.getAttribute('data-confirm') || 'Are you sure you want to delete this record?';
        if (!confirm(msg)) {
            e.preventDefault();
        }
    }
});

// Live client-side search/filter for tables with class "searchable"
function liveSearch(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    if (!input || !table) return;

    input.addEventListener('keyup', function () {
        const filter = input.value.toLowerCase();
        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
}

// Auto-hide alert messages after a few seconds
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(a => {
        setTimeout(() => { a.style.transition = 'opacity 0.5s'; a.style.opacity = '0'; }, 4000);
        setTimeout(() => { a.remove(); }, 4600);
    });
});
