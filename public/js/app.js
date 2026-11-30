(() => {
    'use strict';

    const KEY = 'atheus.openCard';
    let openCard = null;

    /* ---------- Card: expandir / fechar ---------- */
    function openBudget(card) {
        if (openCard === card) return;
        closeBudget();

        // Mantém o espaço do card no quadro, para as colunas não "pularem"
        card.parentElement.style.height = card.offsetHeight + 'px';
        card.classList.add('is-open');
        card.scrollTop = 0;
        document.body.classList.add('has-open');
        openCard = card;

        try { sessionStorage.setItem(KEY, card.dataset.id); } catch (_) {}
    }

    function closeBudget() {
        if (!openCard) return;
        openCard.classList.remove('is-open');
        openCard.parentElement.style.height = '';
        document.body.classList.remove('has-open');
        openCard = null;

        try { sessionStorage.removeItem(KEY); } catch (_) {}
    }

    /* ---------- Modais ---------- */
    function todayLocal() {
        const d = new Date();
        return new Date(d.getTime() - d.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
    }

    function openModal(btn) {
        const dlg = document.getElementById('dlg-' + btn.dataset.modal);
        if (!dlg) return;

        const form = dlg.querySelector('form');
        form.reset();
        form.action = btn.dataset.action;

        const spoof = form.querySelector('input[name="_method"]');
        if (spoof) spoof.value = (btn.dataset.method || 'POST').toUpperCase();

        const title = dlg.querySelector('[data-title]');
        if (title && btn.dataset.title) title.textContent = btn.dataset.title;

        const msg = dlg.querySelector('[data-message]');
        if (msg) msg.textContent = btn.dataset.message || '';

        const fill = btn.dataset.fill ? JSON.parse(btn.dataset.fill) : {};
        Object.entries(fill).forEach(([name, value]) => {
            const el = form.elements[name];
            if (el) el.value = value ?? '';
        });

        if (dlg.id === 'dlg-entry' && !fill.occurred_on) {
            form.elements.occurred_on.value = todayLocal();
        }

        dlg.showModal();
        const first = form.querySelector('input:not([type="hidden"])');
        if (first) first.focus();
    }

    /* ---------- Eventos ---------- */
    document.addEventListener('click', (e) => {
        const modalBtn = e.target.closest('[data-modal]');
        if (modalBtn) { openModal(modalBtn); return; }

        const dismiss = e.target.closest('[data-dismiss]');
        if (dismiss) { dismiss.closest('dialog').close(); return; }

        // clique no fundo escuro de um <dialog>
        if (e.target.tagName === 'DIALOG') { e.target.close(); return; }

        if (e.target.closest('[data-close]') || e.target.classList.contains('backdrop')) {
            closeBudget();
            return;
        }

        const card = e.target.closest('[data-card]');
        if (card && !card.classList.contains('is-open')) openBudget(card);
    });

    // Esc fecha primeiro o modal (nativo) e, sem modal aberto, o card
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !document.querySelector('dialog[open]')) closeBudget();

        if ((e.key === 'Enter' || e.key === ' ') && e.target.matches('[data-card]:not(.is-open)')) {
            e.preventDefault();
            openBudget(e.target);
        }
    });

    // Depois de salvar, a página recarrega: reabre o card em que a pessoa estava
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-card]').forEach((c) => c.setAttribute('tabindex', '0'));

        let id = null;
        try { id = sessionStorage.getItem(KEY); } catch (_) {}
        if (!id) return;

        const card = document.querySelector('[data-card][data-id="' + id + '"]');
        if (card) openBudget(card);
    });
})();