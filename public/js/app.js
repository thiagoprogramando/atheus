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

    // As categorias de cada orçamento vêm da página em window.ATHEUS_CATEGORIES
    function fillCategorySelect(form, budgetId) {
        const select = form.elements.category_id;
        if (!select) return;

        const list = (window.ATHEUS_CATEGORIES || {})[budgetId] || [];

        select.length = 0;
        select.add(new Option('Sem categoria', ''));
        list.forEach((c) => select.add(new Option(c.name, c.id)));

        // sem categorias cadastradas, o campo nem aparece
        select.closest('.field').hidden = list.length === 0;
    }

    function openModal(btn) {
        const dlg = document.getElementById('dlg-' + btn.dataset.modal);
        if (!dlg) return;

        // Alguns diálogos são só listas (sem formulário)
        const form = dlg.querySelector('form');
        if (form) {
            form.reset();
            form.action = btn.dataset.action;

            const spoof = form.querySelector('input[name="_method"]');
            if (spoof) spoof.value = (btn.dataset.method || 'POST').toUpperCase();

            // as opções precisam existir antes de aplicar o valor salvo
            if (dlg.id === 'dlg-entry') fillCategorySelect(form, btn.dataset.budget);

            const fill = btn.dataset.fill ? JSON.parse(btn.dataset.fill) : {};
            Object.entries(fill).forEach(([name, value]) => {
                const el = form.elements[name];
                if (el) el.value = value ?? '';
            });

            if (dlg.id === 'dlg-entry' && !fill.occurred_on) {
                form.elements.occurred_on.value = todayLocal();
            }
        }

        const title = dlg.querySelector('h3[data-title]');
        if (title && btn.dataset.title) title.textContent = btn.dataset.title;

        const msg = dlg.querySelector('p[data-message]');
        if (msg) msg.textContent = btn.dataset.message || '';

        dlg.showModal();

        const first = dlg.querySelector('input:not([type="hidden"]), select');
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

        /* ---------- Menu superior (celular e tablet) ---------- */
    const menuBtn = document.querySelector('[data-menu-toggle]');
    const topnav  = document.getElementById('topnav');

    function setMenu(open) {
        topnav.classList.toggle('is-open', open);
        menuBtn.setAttribute('aria-expanded', String(open));
        menuBtn.setAttribute('aria-label', open ? 'Fechar menu' : 'Abrir menu');
    }

    if (menuBtn && topnav) {
        menuBtn.addEventListener('click', () => setMenu(!topnav.classList.contains('is-open')));

        // escolher uma opção que abre diálogo fecha o painel
        topnav.addEventListener('click', (e) => {
            if (e.target.closest('[data-modal]')) setMenu(false);
        });

        // toque fora da barra e Esc também fecham
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.topbar')) setMenu(false);
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') setMenu(false);
        });

        // ao girar o celular ou alargar a janela, volta ao estado fechado
        window.matchMedia('(min-width: 900px)').addEventListener('change', (e) => {
            if (e.matches) setMenu(false);
        });
    }

        /* ---------- Menu da conta (desktop) ---------- */
    const userMenu = document.querySelector('[data-usermenu]');

    if (userMenu) {
        const userBtn = userMenu.querySelector('[data-usermenu-toggle]');
        const isMobileNav = () => window.matchMedia('(max-width: 899.98px)').matches;

        const setUserMenu = (open) => {
            userMenu.classList.toggle('is-open', open);
            userBtn.setAttribute('aria-expanded', String(open));
        };

        userBtn.addEventListener('click', () => {
            if (isMobileNav()) return; // no celular a lista já fica aberta dentro do painel
            setUserMenu(!userMenu.classList.contains('is-open'));
        });

        document.addEventListener('click', (e) => {
            if (!e.target.closest('[data-usermenu]')) setUserMenu(false);
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && userMenu.classList.contains('is-open')) {
                setUserMenu(false);
                userBtn.focus();
            }
        });
    }
})();