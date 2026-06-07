'use strict';

function sumTwoLargest(arr) {
    if (!Array.isArray(arr) || arr.length < 2) return null;
    let first = -Infinity, second = -Infinity;
    let firstIdx = -1, secondIdx = -1;
    for (let i = 0; i < arr.length; i++) {
        const x = arr[i];
        if (typeof x !== 'number' || Number.isNaN(x)) return null;
        if (x >= first) {
            second = first; secondIdx = firstIdx;
            first = x; firstIdx = i;
        } else if (x >= second) {
            second = x; secondIdx = i;
        }
    }
    return { sum: first + second, firstIdx, secondIdx };
}

const inp = document.getElementById('inp');
const btn = document.getElementById('btn');
const ex = document.getElementById('ex');
const out = document.getElementById('out');
const nums = document.getElementById('nums');

function parseArray(s) {
    return s.split(/[,\s]+/).filter(Boolean).map(Number);
}

function go() {
    const arr = parseArray(inp.value);
    nums.innerHTML = '';

    if (arr.length < 2 || arr.some(Number.isNaN)) {
        out.textContent = 'Нужно минимум 2 числа, без нечисловых значений.';
        out.className = 'out no';
        return;
    }

    const res = sumTwoLargest(arr);
    out.innerHTML = `Два наибольших: <strong>${arr[res.firstIdx]}</strong> и
                     <strong>${arr[res.secondIdx]}</strong>. Сумма = <strong>${res.sum}</strong>.`;
    out.className = 'out ok';

    arr.forEach((x, i) => {
        const el = document.createElement('span');
        el.className = 'n';
        el.textContent = x;
        if (i === res.firstIdx) el.classList.add('first');
        else if (i === res.secondIdx) el.classList.add('second');
        nums.appendChild(el);
    });
}

const examples = [
    '3, 7, 2, 9, 5, 8, 1',
    '5, 5, 5, 5, 5',
    '-3, -1, -7, -2',
    '100, 50, 99, 50',
    '1, 1, 1, 2, 2'
];
btn.addEventListener('click', go);
ex.addEventListener('click', () => {
    inp.value = examples[Math.floor(Math.random() * examples.length)];
    go();
});
go();
