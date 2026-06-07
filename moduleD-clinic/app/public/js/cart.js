'use strict';
(function () {
    const csrf = (window.MEDIKA && window.MEDIKA.csrf) || '';
    const badge = document.getElementById('cart-badge');
    const toastHost = document.getElementById('toast-host');

    function updateBadge(n) {
        if (!badge) return;
        badge.dataset.count = n;
        badge.textContent = n;
        if (n > 0) badge.removeAttribute('hidden'); else badge.setAttribute('hidden', '');
    }

    function toast(title, sub, kind) {
        if (!toastHost) return;
        const t = document.createElement('div');
        t.className = 'toast ' + (kind === 'err' ? 'toast-err' : 'toast-ok');
        t.innerHTML = '<strong></strong><small></small>';
        t.querySelector('strong').textContent = title;
        t.querySelector('small').textContent = sub || '';
        toastHost.appendChild(t);
        setTimeout(() => {
            t.classList.add('leaving');
            setTimeout(() => t.remove(), 250);
        }, 2800);
    }

    document.querySelectorAll('form.add-cart').forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = form.querySelector('button');
            const orig = btn.textContent;
            btn.disabled = true;
            btn.textContent = '...';
            try {
                const data = new FormData(form);
                if (csrf && !data.get('_csrf')) data.set('_csrf', csrf);
                const res = await fetch('/api/cart/add', {
                    method: 'POST',
                    body: data,
                    headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'fetch' }
                });
                const json = await res.json();
                if (!res.ok || !json.ok) {
                    throw new Error(json.error || 'Не удалось добавить услугу');
                }
                updateBadge(json.count);
                toast('Добавлено в корзину', json.name + ' · ' + json.price, 'ok');
                btn.classList.add('added');
                btn.textContent = '✓ В корзине';
                setTimeout(() => {
                    btn.classList.remove('added');
                    btn.textContent = orig;
                    btn.disabled = false;
                }, 1200);
            } catch (err) {
                toast('Ошибка', err.message, 'err');
                btn.textContent = orig;
                btn.disabled = false;
            }
        });
    });
})();
