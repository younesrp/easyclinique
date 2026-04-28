// EasyClinique - Main JS
// Vanilla JS only — no framework

// Auto-dismiss toasts
document.addEventListener('DOMContentLoaded', function () {
    const toasts = document.querySelectorAll('[data-toast]');
    toasts.forEach(toast => {
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    });

    // Confirmation before delete/archive
    const confirmForms = document.querySelectorAll('[data-confirm]');
    confirmForms.forEach(form => {
        form.addEventListener('submit', function (e) {
            const msg = this.dataset.confirm || 'Êtes-vous sûr de vouloir effectuer cette action ?';
            if (!confirm(msg)) {
                e.preventDefault();
            }
        });
    });

    // Sidebar mobile toggle
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('-translate-x-full');
        });
    }
});

// Modal helpers
window.openModal = function(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
};

window.closeModal = function(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
};

// IMC Calculator for vital signs form
window.calculateIMC = function() {
    const poids = parseFloat(document.getElementById('poids')?.value);
    const taille = parseFloat(document.getElementById('taille')?.value);
    const imcDisplay = document.getElementById('imc-display');
    const imcInput = document.getElementById('imc');

    if (poids > 0 && taille > 0) {
        const tailleM = taille / 100;
        const imc = (poids / (tailleM * tailleM)).toFixed(1);
        if (imcDisplay) {
            imcDisplay.textContent = imc;
            imcDisplay.className = 'font-bold text-lg ';
            if (imc < 18.5) imcDisplay.classList.add('text-warning');
            else if (imc < 25) imcDisplay.classList.add('text-accent');
            else if (imc < 30) imcDisplay.classList.add('text-warning');
            else imcDisplay.classList.add('text-danger');
        }
        if (imcInput) imcInput.value = imc;
    }
};

// Tension arterielle color check
window.checkTension = function() {
    const sys = parseFloat(document.getElementById('tension_systolique')?.value);
    const dia = parseFloat(document.getElementById('tension_diastolique')?.value);
    const sysEl = document.getElementById('tension_systolique');
    const diaEl = document.getElementById('tension_diastolique');

    if (sysEl && sys > 140) {
        sysEl.classList.add('border-danger', 'text-danger');
    } else if (sysEl) {
        sysEl.classList.remove('border-danger', 'text-danger');
    }
    if (diaEl && dia > 90) {
        diaEl.classList.add('border-danger', 'text-danger');
    } else if (diaEl) {
        diaEl.classList.remove('border-danger', 'text-danger');
    }
};

// FullCalendar date click → fill modal
window.handleCalendarDateClick = function(dateStr) {
    const input = document.getElementById('modal-date-heure');
    if (input) {
        input.value = dateStr + 'T09:00';
    }
    openModal('modal-create-appointment');
};
