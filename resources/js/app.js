const root = document.documentElement;
const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const sidebarClose = document.querySelector('[data-sidebar-close]');

function closeSidebar() {
    root.classList.remove('sidebar-open');
    sidebarToggle?.setAttribute('aria-expanded', 'false');
}

sidebarToggle?.addEventListener('click', () => {
    const isOpen = root.classList.toggle('sidebar-open');
    sidebarToggle.setAttribute('aria-expanded', String(isOpen));
});

sidebarClose?.addEventListener('click', closeSidebar);
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeSidebar();
});

document.querySelectorAll('[data-dismiss]').forEach((button) => {
    button.addEventListener('click', () => button.closest('.flash-message')?.remove());
});

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});

document.querySelector('[data-print]')?.addEventListener('click', () => window.print());

const transactionForm = document.querySelector('[data-transaction-form]');
if (transactionForm) {
    const typeSelect = transactionForm.querySelector('[data-type-select]');
    const weightInput = transactionForm.querySelector('[data-weight]');
    const rateInput = transactionForm.querySelector('[data-rate]');
    const preview = transactionForm.querySelector('[data-total-preview]');
    const rupiah = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });

    const updateTotal = () => {
        const weight = Number.parseFloat(weightInput.value);
        const rate = Number.parseFloat(rateInput.value);
        const total = Number.isFinite(weight) && Number.isFinite(rate) ? weight * rate : 0;
        preview.textContent = `Rp ${rupiah.format(Math.round(total))}`;
    };

    typeSelect.addEventListener('change', () => {
        const rate = typeSelect.selectedOptions[0]?.dataset.rate;
        if (rate !== undefined) rateInput.value = rate;
        updateTotal();
    });

    weightInput.addEventListener('input', updateTotal);
    rateInput.addEventListener('input', updateTotal);
    updateTotal();
}

document.querySelectorAll('.app-form, .filter-toolbar').forEach((form) => {
    form.addEventListener('submit', () => {
        const button = form.querySelector('button[type="submit"]');
        if (!button || button.disabled) return;
        button.disabled = true;
        button.dataset.originalLabel = button.textContent.trim();
        button.textContent = 'Memproses...';
    });
});
