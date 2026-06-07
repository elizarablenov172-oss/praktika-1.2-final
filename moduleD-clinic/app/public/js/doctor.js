'use strict';
(function () {
    const modal = document.getElementById('doc-modal');
    if (!modal) return;

    const els = {
        image:      document.getElementById('dm-image'),
        name:       document.getElementById('dm-name'),
        spec:       document.getElementById('dm-spec'),
        full:       document.getElementById('dm-full'),
        experience: document.getElementById('dm-experience'),
        education:  document.getElementById('dm-education'),
        schedule:   document.getElementById('dm-schedule'),
    };

    let lastFocus = null;

    function open(card) {
        const d = card.dataset;
        els.image.src = d.image || '';
        els.image.alt = d.name || '';
        els.name.textContent = d.name || '';
        els.spec.textContent = d.specialty || '';
        els.full.textContent = d.full || '';
        els.experience.textContent = (d.experience || '0') + ' лет';
        els.education.textContent = d.education || '—';
        els.schedule.textContent = d.schedule || '—';

        lastFocus = document.activeElement;
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
        modal.querySelector('.modal-close').focus();
    }

    function close() {
        modal.hidden = true;
        document.body.style.overflow = '';
        if (lastFocus && typeof lastFocus.focus === 'function') lastFocus.focus();
    }

    document.querySelectorAll('.doctor-card').forEach(c => {
        c.addEventListener('click', () => open(c));
        c.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(c); }
        });
    });

    modal.querySelectorAll('[data-close]').forEach(b => b.addEventListener('click', close));
    document.addEventListener('keydown', e => {
        if (!modal.hidden && e.key === 'Escape') close();
    });
})();
