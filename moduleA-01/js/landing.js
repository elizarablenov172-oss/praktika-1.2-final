// Лёгкий рантайм: подсветка пройденных задач (localStorage)
(function () {
    'use strict';
    const VISITED_KEY = 'medika.moduleA.visited';
    let visited = [];
    try { visited = JSON.parse(localStorage.getItem(VISITED_KEY) || '[]'); } catch (e) {}

    document.querySelectorAll('.card').forEach(card => {
        const href = card.getAttribute('href');
        if (visited.includes(href)) {
            card.style.borderColor = 'rgba(0, 212, 204, 0.55)';
        }
        card.addEventListener('click', () => {
            if (!visited.includes(href)) {
                visited.push(href);
                localStorage.setItem(VISITED_KEY, JSON.stringify(visited));
            }
        });
    });
})();
