'use strict';
(function () {
    const root = document.getElementById('countdown');
    const hero = document.getElementById('hero');
    if (!root || !hero) return;

    const target = new Date((hero.dataset.countdownTo || '').replace(' ', 'T'));
    if (!target.getTime()) return;

    const els = {
        d: root.querySelector('[data-cd="d"]'),
        h: root.querySelector('[data-cd="h"]'),
        m: root.querySelector('[data-cd="m"]'),
        s: root.querySelector('[data-cd="s"]'),
    };

    function pad(n) { return String(n).padStart(2, '0'); }

    function tick() {
        const diff = target.getTime() - Date.now();
        if (diff <= 0) {
            root.querySelector('.cd-title').textContent = 'Новый корпус открыт!';
            els.d.textContent = '0'; els.h.textContent = '00'; els.m.textContent = '00'; els.s.textContent = '00';
            return false;
        }
        const days  = Math.floor(diff / 86400000);
        const hours = Math.floor((diff % 86400000) / 3600000);
        const mins  = Math.floor((diff % 3600000) / 60000);
        const secs  = Math.floor((diff % 60000) / 1000);
        els.d.textContent = days;
        els.h.textContent = pad(hours);
        els.m.textContent = pad(mins);
        els.s.textContent = pad(secs);
        return true;
    }

    if (tick()) {
        root.hidden = false;
        const t = setInterval(() => { if (!tick()) clearInterval(t); }, 1000);
    }
})();
