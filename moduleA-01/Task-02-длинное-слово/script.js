'use strict';

function longestWord(text) {
    if (typeof text !== 'string') return '';
    const words = text.match(/\p{L}+/gu) || [];
    if (words.length === 0) return '';
    let best = words[0];
    for (const w of words) {
        if ([...w].length > [...best].length) best = w;
    }
    return best;
}

const inp = document.getElementById('inp');
const btn = document.getElementById('btn');
const ex = document.getElementById('ex');
const out = document.getElementById('out');
const all = document.getElementById('all');

function go() {
    const value = inp.value.trim();
    if (!value) {
        out.textContent = 'Введите текст.';
        out.className = 'out';
        all.innerHTML = '';
        return;
    }
    const winner = longestWord(value);
    const words = value.match(/\p{L}+/gu) || [];
    out.innerHTML = `Самое длинное слово: <strong>«${winner}»</strong> (${[...winner].length} симв.)`;
    out.className = 'out ok';
    all.innerHTML = '';
    let used = false;
    words.forEach((w) => {
        const chip = document.createElement('span');
        chip.className = 'word-chip';
        if (!used && w === winner) {
            chip.classList.add('win');
            used = true;
        }
        chip.textContent = w;
        all.appendChild(chip);
    });
}

btn.addEventListener('click', go);
ex.addEventListener('click', () => {
    inp.value = 'Поликлиника МЕДИКА предлагает высококвалифицированное диагностическое обслуживание пациентов.';
    go();
});
