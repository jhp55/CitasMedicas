import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();


// Máscara de miles para valores monetarios (ej. $ 150.000).
document.addEventListener('DOMContentLoaded', () => {
    const formatThousands = (value) => {
        const digits = String(value ?? '').replace(/\D/g, '').slice(0, 8);
        return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    };

    document.querySelectorAll('[data-money-mask]').forEach((input) => {
        input.value = formatThousands(input.value);
        input.addEventListener('input', () => {
            const start = input.selectionStart;
            const before = input.value;
            input.value = formatThousands(before);
            if (start !== null) input.setSelectionRange(input.value.length, input.value.length);
        });
        const form = input.closest('form');
        if (form) form.addEventListener('submit', () => {
            input.value = input.value.replace(/\D/g, '');
        }, { once: true });
    });

    // Solo dígitos en teléfono y documentos numéricos; no agrega puntos para no alterar identificadores.
    document.querySelectorAll('[data-digits-only]').forEach((input) => {
        input.addEventListener('input', () => {
            input.value = input.value.replace(/\D/g, '').slice(0, Number(input.dataset.maxDigits || 15));
        });
    });
});
