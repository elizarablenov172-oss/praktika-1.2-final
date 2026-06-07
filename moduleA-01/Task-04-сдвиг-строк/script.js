'use strict';

function shiftedDiff(a, b) {
    if (typeof a !== 'string' || typeof b !== 'string') return -1;
    if (a.length !== b.length) return -1;
    return (b + b).indexOf(a);
}

const aEl = document.getElementById('a');
const bEl = document.getElementById('b');
const btn = document.getElementById('btn');
const ex = document.getElementById('ex');
const out = document.getElementById('out');
const vis = document.getElementById('vis');

const examples = [
    ['coffee', 'eecoff'],
    ['eecoff', 'coffee'],
    ['hello', 'lohel'],
    ['abc', 'cab'],
    ['медика', 'икамед'],
    ['abc', 'xyz'],
    ['short', 'longer']
];

function go() {
    const a = aEl.value;
    const b = bEl.value;
    const result = shiftedDiff(a, b);
    vis.innerHTML = '';

    if (result === -1) {
        out.innerHTML = `Строки несовместимы: результат <strong>-1</strong>.`;
        out.className = 'out no';
    } else {
        out.innerHTML = `Сдвиг: <strong>${result}</strong> символов.`;
        out.className = 'out ok';
        for (let i = 0; i < a.length; i++) {
            const span = document.createElement('span');
            span.className = 'ch';
            span.textContent = a[i];
            if (i < result) span.classList.add('hi');
            vis.appendChild(span);
        }
    }
}

btn.addEventListener('click', go);
ex.addEventListener('click', () => {
    const [a, b] = examples[Math.floor(Math.random() * examples.length)];
    aEl.value = a; bEl.value = b; go();
});
go();
