(() => {
    'use strict';

    const ALLOWED = /^[\x21-\x40\x5B-\x60\x7B-\x7E]$/;

    document.querySelectorAll('[data-pin]').forEach(init);

    function init(group) {
        const size   = parseInt(group.dataset.length, 10) || 6;
        const boxes  = [...group.querySelectorAll('.pin-box')];
        const hidden = group.querySelector('[data-pin-value]');

        const sync = () => { hidden.value = boxes.map((b) => b.value).join(''); };

        const focusBox = (i) => {
            const box = boxes[Math.max(0, Math.min(i, size - 1))];
            box.focus();
            box.select();
        };

        const shake = () => {
            group.classList.remove('is-shake');
            void group.offsetWidth;
            group.classList.add('is-shake');
        };

        const distribute = (start, text) => {
            const chars = [...text].filter((c) => ALLOWED.test(c));

            if (!chars.length) {
                sync();
                shake();
                return;
            }

            chars.slice(0, size - start).forEach((c, k) => { boxes[start + k].value = c; });
            sync();
            focusBox(start + chars.length);
        };

        boxes.forEach((box, i) => {
            box.addEventListener('focus', () => box.select());

            box.addEventListener('input', () => {
                const text = box.value;
                box.value = '';
                distribute(i, text);
            });

            box.addEventListener('paste', (e) => {
                e.preventDefault();
                distribute(i, (e.clipboardData || window.clipboardData).getData('text'));
            });

            box.addEventListener('keydown', (e) => {
                switch (e.key) {
                    case 'Backspace':
                        e.preventDefault();
                        if (box.value) {
                            box.value = '';
                        } else if (i > 0) {
                            boxes[i - 1].value = '';
                            focusBox(i - 1);
                        }
                        sync();
                        break;
                    case 'Delete':
                        e.preventDefault();
                        box.value = '';
                        sync();
                        break;
                    case 'ArrowLeft':
                        e.preventDefault();
                        focusBox(i - 1);
                        break;
                    case 'ArrowRight':
                        e.preventDefault();
                        focusBox(i + 1);
                        break;
                }
            });
        });

        const form = group.closest('form');
        if (form) {
            form.addEventListener('submit', (e) => {
                sync();
                if (hidden.value.length !== size) {
                    e.preventDefault();
                    const firstEmpty = boxes.findIndex((b) => !b.value);
                    focusBox(firstEmpty === -1 ? 0 : firstEmpty);
                    shake();
                }
            });
        }
    }
})();